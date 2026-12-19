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
 const targets=routes.map(r=>[r,r]);
 // Discover a common product using the actual shop links, not guessed slugs.
 try{
 const links=await Promise.all(pages.map(async(p,i)=>{await p.goto(origins[i]+'/shop/',{waitUntil:'domcontentloaded',timeout:45000});return p.locator('a[href*="/product/"]').evaluateAll(as=>as.map(a=>a.href));}));
 const slug=u=>new URL(u).pathname.split('/').filter(Boolean).at(-1);
 const match=links[0].find(u=>links[1].some(v=>slug(v)===slug(u)));
 if(match) targets.push([new URL(match).pathname,new URL(links[1].find(v=>slug(v)===slug(match))).pathname.replace(/^\/venture/,'')]);
 }catch(e){report.push({viewport:viewport.width,discoveryError:String(e)});}
 for(const [a,b] of targets){
 const key=viewport.width+'-'+(a.replace(/[^a-z0-9]+/gi,'-').replace(/^-|-$/g,'')||'home');
 const result={key,paths:[a,b],pages:[]};
 for(let i=0;i<2;i++){
 const p=pages[i];try{
 const response=await p.goto(origins[i]+[a,b][i],{waitUntil:'domcontentloaded',timeout:45000});
 await p.evaluate(async()=>{await document.fonts.ready;});
 await p.waitForTimeout(700);
 // Close only recognizable newsletter dialogs.
 const close=p.locator('dialog[open] button[aria-label*="close" i], [role="dialog"] button[aria-label*="close" i]').first();
 if(await close.isVisible()) await close.click().catch(()=>{});
 const metrics=await p.evaluate(()=>({title:document.title,heading:document.querySelector('h1')?.innerText,overflow:document.documentElement.scrollWidth>innerWidth,sections:[...document.querySelectorAll('main > *, .product-layout, #reviews')].slice(0,30).map(e=>{const r=e.getBoundingClientRect(),s=getComputedStyle(e);return {tag:e.tagName,classes:e.className,x:r.x,y:r.y,width:r.width,height:r.height,font:s.fontFamily,padding:s.padding};})}));
 await p.screenshot({path:out+'/'+key+'-'+i+'.png',animations:'disabled',timeout:30000});
 result.pages.push({status:response?.status(),url:p.url(),...metrics});
 }catch(e){result.pages.push({error:String(e)});}
 }
 if(result.pages.every(p=>p.status===200)&&fs.existsSync(out+'/'+key+'-0.png')&&fs.existsSync(out+'/'+key+'-1.png')){
 const x=PNG.sync.read(fs.readFileSync(out+'/'+key+'-0.png')),y=PNG.sync.read(fs.readFileSync(out+'/'+key+'-1.png')),d=new PNG({width:x.width,height:x.height});
 result.pixelDifference=pixelmatch(x.data,y.data,d.data,x.width,x.height,{threshold:.15})/(x.width*x.height);
 fs.writeFileSync(out+'/'+key+'-diff.png',PNG.sync.write(d));
 }
 report.push(result);
 }
 await Promise.all(contexts.map(c=>c.close()));
}
await browser.close();
fs.writeFileSync(out+'/report.json',JSON.stringify(report,null,2));
console.log(JSON.stringify(report.map(r=>({key:r.key,pixelDifference:r.pixelDifference,pages:r.pages?.map(p=>({status:p.status,heading:p.heading,overflow:p.overflow,error:p.error}))})),null,2));
