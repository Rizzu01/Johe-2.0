"""Build the upload archive from the runtime files only, then verify every byte."""
from hashlib import sha256
from pathlib import Path
from sys import argv
from zipfile import ZipFile, ZipInfo, ZIP_DEFLATED

root = Path(__file__).resolve().parents[1]
theme = root / "johe-theme"
target = Path(argv[1] if len(argv) > 1 else "johe-theme-v2.zip")
allowed = {
    ".": {".php", ".css", ".png"},
    "inc": {".php"},
    "templates": {".php"},
    "templates/account": {".php"},
    "woocommerce": {".php"},
    "assets": {".css", ".js", ".webp", ".woff", ".txt"},
}
files = {}
for path in sorted(theme.rglob("*")):
    if path.is_dir():
        continue
    folder = path.parent.relative_to(theme).as_posix()
    name = path.relative_to(root).as_posix()
    if (path.is_symlink() or path.suffix not in allowed.get(folder, set())
            or path.name.startswith(".") or path.name in {"catalog.js", "variations.js", "content.js"}):
        raise ValueError(f"Unexpected theme file {name}")
    data = path.read_bytes()
    if path.suffix in {".css", ".php", ".js", ".txt"}:
        data = data.replace(b"\r\n", b"\n")
    files[name] = data

for name in ["index.php", "functions.php", "style.css", "header.php", "footer.php",
             "front-page.php", "screenshot.png", "assets/store.css", "assets/store.js", "inc/pages.php",
             "templates/about-us.php", "templates/account.php", "templates/account/form-login.php",
             "templates/account/dashboard.php", "templates/account/my-account.php", "assets/pages.css",
             "woocommerce/archive-product.php", "woocommerce/single-product.php"]:
    assert files["johe-theme/" + name]
assert b"Theme Name: JOHE" in files["johe-theme/style.css"]
assert b"Version: 2.0.0" in files["johe-theme/style.css"]
with ZipFile(target, "w") as archive:
    for name, data in files.items():
        info = ZipInfo(name)
        info.create_system = 3
        info.external_attr = 0o100644 << 16
        archive.writestr(info, data, compress_type=ZIP_DEFLATED, compresslevel=9)
with ZipFile(target) as archive:
    assert archive.testzip() is None
    assert {name.split("/")[0] for name in archive.namelist()} == {"johe-theme"}
    assert {name: archive.read(name) for name in archive.namelist()} == files
print(f"{len(files)} files verified. SHA-256 {sha256(target.read_bytes()).hexdigest()}")
