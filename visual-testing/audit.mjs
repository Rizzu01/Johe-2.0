import { chromium } from 'playwright';
import pixelmatch from 'pixelmatch';
import { PNG } from 'pngjs';
import fs from 'node:fs';
const out='visual-report'; fs.mkdirSync(out,{recursive:true});
const browser=await chromium.launch({headless:true});
const origins=['https://sereva-silver-storefront.vercel.app','https://johe.in/venture'];
const routes=['/','/shop/','/wishlist/','/cart/','/checkout/','/my-account/','/about-us/','/contact/','/faq/','/order-tracking/','/blog/'];
const report=[];
for(const viewport of [{width:1440,height:1000},{width:768,height:1024},{width:390,height:844}]){
 const contexts=await Promise.all(origins.map((_,i)=>browser.newContext({viewport,deviceScaleFactor:1,...(i===1&&process.env.STAGING_USER?{httpCredentials:{username:process.env.STAGING_USER,password:process.env.STAGING_PASSWORD||'',origin:'https://johe.in'}}:{})})));
 const pages=await Promise.all(contexts.map(c=>c.newPage()));
 const targets=routes.map(r=>[origins[0]+r,origins[1]+r]);
 // Discover a common product using the actual shop links, not guessed slugs.
 try{
 const links=await Promise.all(pages.map(async(p,i)=>{await p.goto(origins[i]+'/shop/',{waitUntil:'domcontentloaded',timeout:45000});return p.locator('a[href*="/product/"]').evaluateAll(as=>as.map(a=>a.href));}));
 const slug=u=>new URL(u).pathname.split('/').filter(Boolean).at(-1);
 const match=links[0].find(u=>links[1].some(v=>slug(v)===slug(u)));
 if(match) targets.push([match,links[1].find(v=>slug(v)===slug(match))]);
 }catch(e){report.push({viewport:viewport.width,discoveryError:String(e)});}
 for(const [a,b] of targets){
 const key=viewport.width+'-'+(new URL(a).pathname.replace(/[^a-z0-9]+/gi,'-').replace(/^-|-$/g,'')||'home');
 const result={key,paths:[a,b],pages:[]};
 for(let i=0;i<2;i++){
 const p=pages[i];try{
 const response=await p.goto([a,b][i],{waitUntil:'domcontentloaded',timeout:45000});
 await p.evaluate(async()=>{await document.fonts.ready;});
 await p.waitForTimeout(700);
 // Close only recognizable newsletter dialogs.
 const close=p.locator('dialog[open] button[aria-label*="close" i], [role="dialog"] button[aria-label*="close" i]').first();
 if(await close.isVisible()) await close.click().catch(()=>{});
 const metrics=await p.evaluate(()=>({title:document.title,heading:document.querySelector('h1')?.innerText,overflow:document.documentElement.scrollWidth>innerWidth,sections:[...document.querySelectorAll('main > *, .product-layout, #reviews')].slice(0,30).map(e=>{const r=e.getBoundingClientRect(),s=getComputedStyle(e);return {tag:e.tagName,classes:e.className,x:r.x,y:r.y,width:r.width,height:r.height,font:s.fontFamily,padding:s.padding};})}));
 await p.screenshot({path:out+'/'+key+'-'+i+'-full.png',fullPage:true,animations:'disabled',timeout:30000});
 await p.screenshot({path:out+'/'+key+'-'+i+'.png',animations:'disabled',timeout:30000});
 result.pages.push({status:response?.status(),url:p.url(),...metrics});
 const sections=p.locator('main > section, main > .product-layout, main > article, #reviews');
 for(let n=0;n<Math.min(await sections.count(),15);n++){const el=sections.nth(n);if(await el.isVisible()) await el.screenshot({path:out+'/'+key+'-'+i+'-section-'+n+'.png',animations:'disabled',timeout:10000}).catch(()=>{});}
 }catch(e){result.pages.push({error:String(e)});}
 }
 if(result.pages.every(p=>p.status===200)&&fs.existsSync(out+'/'+key+'-0.png')&&fs.existsSync(out+'/'+key+'-1.png')){
 const x=PNG.sync.read(fs.readFileSync(out+'/'+key+'-0.png')),y=PNG.sync.read(fs.readFileSync(out+'/'+key+'-1.png')),d=new PNG({width:x.width,height:x.height});
 result.pixelDifference=pixelmatch(x.data,y.data,d.data,x.width,x.height,{threshold:.15})/(x.width*x.height);
 fs.writeFileSync(out+'/'+key+'-diff.png',PNG.sync.write(d));
 }
 if(result.pages.length===2){
 const left=result.pages[0].sections||[],right=result.pages[1].sections||[];
 result.sectionComparison=left.map((s,n)=>{const t=right.find(r=>r.classes&&r.classes===s.classes)||right[n];return {reference:s,staging:t||null,delta:t?{width:t.width-s.width,height:t.height-s.height,y:t.y-s.y,paddingChanged:t.padding!==s.padding,fontChanged:t.font!==s.font}:null};});
 }
 report.push(result);
 }
 await Promise.all(contexts.map(c=>c.close()));
}
await browser.close();
fs.writeFileSync(out+'/report.json',JSON.stringify(report,null,2));
console.log(JSON.stringify(report.map(r=>({key:r.key,sectionComparison:r.sectionComparison,pixelDifference:r.pixelDifference,pages:r.pages?.map(p=>({status:p.status,heading:p.heading,url:p.url,overflow:p.overflow,error:p.error}))})),null,2));
