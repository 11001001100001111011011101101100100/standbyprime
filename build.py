#!/usr/bin/env python3
"""
build.py - package the StandbyPRIME sandbox.

Outputs (in ./dist):
  standbyprime-blueprint.json  WordPress Playground blueprint (theme + seed + shim, all inline)
  standbyprime-theme.zip       Installable theme zip for the real host (Appearance > Themes > Add New > Upload)

Python standard library only. Run:  python build.py
"""
import json
import pathlib
import sys
import urllib.parse
import zipfile

ROOT = pathlib.Path(__file__).resolve().parent
THEME_DIR = ROOT / "theme" / "standbyprime"
SEED = ROOT / "sandbox" / "seed.php"
SHIM = ROOT / "sandbox" / "standbyprime-sandbox.php"
DIST = ROOT / "dist"
SLUG = "standbyprime"
WP_THEMES = "/wordpress/wp-content/themes/" + SLUG
WP_MU = "/wordpress/wp-content/mu-plugins"


def theme_files():
    return sorted(p for p in THEME_DIR.rglob("*") if p.is_file())


def literal(name, text):
    return {"resource": "literal", "name": name, "contents": text}


def build_blueprint():
    steps = []
    dirs = {WP_THEMES, WP_MU}
    for f in theme_files():
        dirs.add(WP_THEMES + "/" + f.parent.relative_to(THEME_DIR).as_posix() if f.parent != THEME_DIR else WP_THEMES)
    for d in sorted(dirs):
        steps.append({"step": "mkdir", "path": d})

    for f in theme_files():
        rel = f.relative_to(THEME_DIR).as_posix()
        steps.append({
            "step": "writeFile",
            "path": WP_THEMES + "/" + rel,
            "data": literal(f.name, f.read_text(encoding="utf-8")),
        })

    steps.append({
        "step": "writeFile",
        "path": WP_MU + "/standbyprime-sandbox.php",
        "data": literal("standbyprime-sandbox.php", SHIM.read_text(encoding="utf-8")),
    })
    steps.append({"step": "activateTheme", "themeFolderName": SLUG})
    steps.append({"step": "runPHP", "code": SEED.read_text(encoding="utf-8")})

    return {
        "$schema": "https://playground.wordpress.net/blueprint-schema.json",
        "meta": {
            "title": "StandbyPRIME sandbox",
            "author": "David Jackson",
            "description": "Design preview for StandbyPRIME generator repair & maintenance (Richmond, VA).",
        },
        "landingPage": "/",
        "preferredVersions": {"php": "8.2", "wp": "latest"},
        "features": {"networking": True},
        "login": True,
        "steps": steps,
    }


def build_zip(path):
    with zipfile.ZipFile(path, "w", zipfile.ZIP_DEFLATED) as z:
        for f in theme_files():
            # forward-slash arcnames with the theme folder as root (WordPress requirement)
            z.write(f, SLUG + "/" + f.relative_to(THEME_DIR).as_posix())


def main():
    DIST.mkdir(exist_ok=True)
    bp = build_blueprint()
    bp_path = DIST / "standbyprime-blueprint.json"
    bp_path.write_text(json.dumps(bp, indent=2), encoding="utf-8")
    zip_path = DIST / "standbyprime-theme.zip"
    build_zip(zip_path)

    print("Blueprint : %s (%d KB)" % (bp_path, bp_path.stat().st_size // 1024))
    print("Theme zip : %s (%d KB)" % (zip_path, zip_path.stat().st_size // 1024))
    compact = json.dumps(bp, separators=(",", ":"))
    print("Hash-URL length if pasted inline: ~%d chars" % len("https://playground.wordpress.net/#" + urllib.parse.quote(compact)))
    print("Hosted link  : https://playground.wordpress.net/?blueprint-url=<raw URL of standbyprime-blueprint.json>")
    return 0


if __name__ == "__main__":
    sys.exit(main())
