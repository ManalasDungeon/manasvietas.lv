#!/usr/bin/env python3
"""Manās vietās -logo ja kuvakkeet sivuston omalla tyylillä (28.12.2026).

Merkki: kartan nasta (sama karmiininpunainen kuin etusivun kartan paikkamerkit) ja valkoinen Auseklis
viivapiirroksena kuten sivuston latvju zīmes. Sanamerkki "manās vietās.lv" Young Serif -fontista
(sivuston otsikkofontti, SIL OFL; fonts/) poluiksi muutettuna. Värit pamats.css:stä.

Ajo repokansiossa:  python3 scripts/logo.py
Kirjoittaa: favicon.svg, favicon.ico, apple-touch-icon.png, images/icon-192.png, images/icon-512.png,
images/logo/{logo,logo-iskulause,logo-tumma,logo-merkki}.svg  (tarvitsee fontTools, Pillow ja rsvg-convert)
"""
import subprocess
import tempfile
from pathlib import Path

from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.transformPen import TransformPen
from fontTools.ttLib import TTFont

JUURI = Path(__file__).resolve().parent.parent
F = JUURI / "fonts"
fa = TTFont(F / "young-serif-latin-400-normal.woff2")
fb = TTFont(F / "young-serif-latin-ext-400-normal.woff2")

KARMINS = "#9e3039"   # --karmins
TINTE = "#1d2b2d"     # --tinte
SMILTIS = "#e6dfcd"   # --smiltis
VALK = "#fff"
AUS = ("M-26,-11 L-11,-11 L-11,-26 L0,-15 L11,-26 L11,-11 L26,-11 L15,0 L26,11 L11,11 L11,26 L0,15 "
       "L-11,26 L-11,11 L-26,11 L-15,0 Z")
NASTA = "M50,116 L15.78,73.66 A44,44 0 1 1 84.22,73.66 Z"   # ympyrä r 44 (50,46), kärki (50,116)


def teksti(s: str, x: float, y: float, koko: float, vari: str) -> tuple[str, float]:
    osat, sk = [], koko / fa["head"].unitsPerEm
    for ch in s:
        f = fa if ord(ch) in fa.getBestCmap() else fb
        g = f.getBestCmap()[ord(ch)]
        gs = f.getGlyphSet()
        pen = SVGPathPen(gs)
        gs[g].draw(TransformPen(pen, (sk, 0, 0, -sk, x, y)))
        if pen.getCommands():
            osat.append(pen.getCommands())
        x += f["hmtx"][g][0] * sk
    return f'<path fill="{vari}" d="{" ".join(osat)}"/>', x


def merkki(nasta: str = KARMINS, tahti: str = VALK, pieni: bool = False) -> str:
    """Nasta 100 × 120 -ruudussa. pieni=True: favicon (täytetty tähti, ei rengasta)."""
    o = f'<path fill="{nasta}" d="{NASTA}"/>'
    if pieni:
        return o + f'<path fill="{tahti}" transform="translate(50 46) scale(1.24)" d="{AUS}"/>'
    o += f'<circle cx="50" cy="46" r="36" fill="none" stroke="{tahti}" stroke-width="2" opacity=".5"/>'
    o += (f'<path fill="none" stroke="{tahti}" stroke-width="6" stroke-linejoin="miter" '
          f'transform="translate(50 46) scale(1.0)" vector-effect="non-scaling-stroke" d="{AUS}"/>')
    return o + f'<path fill="{tahti}" transform="translate(50 46) scale(.3)" d="{AUS}"/>'


def svg(vb: str, sisalto: str, nimi: str | None = None) -> str:
    t = f' role="img"><title>{nimi}</title>' if nimi else '>'
    return f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="{vb}"{t}{sisalto}</svg>\n'


def logo(teksti_vari: str, lv_vari: str, mk: str, iskulause: str | None = None) -> str:
    k = 56
    r1, x1 = teksti("manās", 126, 62, k, teksti_vari)
    r2, x2 = teksti("vietās", 126, 122, k, teksti_vari)
    r3, x3 = teksti(".lv", x2, 122, k, lv_vari)
    leveys, korkeus, lisa = max(x1, x3) + 6, 140, ""
    if iskulause:
        lisa, xt = teksti(iskulause, 128, 162, 17, teksti_vari)
        korkeus, leveys = 172, max(leveys, xt + 6)
    return svg(f"0 0 {leveys:.0f} {korkeus}", f'<g transform="translate(0 8)">{mk}</g>{r1}{r2}{r3}{lisa}', "Manās vietās")


def png(svg_teksti: str, ulos: Path, koko: int) -> None:
    with tempfile.NamedTemporaryFile("w", suffix=".svg", delete=False) as t:
        t.write(svg_teksti)
    subprocess.run(["rsvg-convert", "-w", str(koko), "-h", str(koko), t.name, "-o", str(ulos)], check=True)


def main() -> None:
    from PIL import Image
    kansio = JUURI / "images" / "logo"
    kansio.mkdir(parents=True, exist_ok=True)
    (kansio / "logo.svg").write_text(logo(TINTE, KARMINS, merkki()))
    (kansio / "logo-iskulause.svg").write_text(logo(TINTE, KARMINS, merkki(), "Latvijas vietu un atklājumu ceļvedis"))
    (kansio / "logo-tumma.svg").write_text(logo(VALK, VALK, merkki(VALK, KARMINS)))    # karmiinille pohjalle
    (kansio / "logo-merkki.svg").write_text(svg("0 0 100 120", merkki(), "Manās vietās"))
    fav = svg("-10 0 120 120", merkki(pieni=True))
    (JUURI / "favicon.svg").write_text(fav)
    kuvake = svg("0 0 160 160", f'<rect width="160" height="160" fill="{SMILTIS}"/><g transform="translate(26 17) scale(.9)">{merkki()}</g>')
    maskable = svg("0 0 160 160", f'<rect width="160" height="160" fill="{SMILTIS}"/><g transform="translate(48 34) scale(.64)">{merkki()}</g>')
    png(kuvake, JUURI / "apple-touch-icon.png", 180)
    png(kuvake, JUURI / "images" / "icon-192.png", 192)
    png(maskable, JUURI / "images" / "icon-512.png", 512)
    with tempfile.TemporaryDirectory() as d:
        koot = []
        for s in (16, 32, 48):
            png(fav, Path(d) / f"{s}.png", s)
            koot.append(Image.open(Path(d) / f"{s}.png"))
        koot[2].save(JUURI / "favicon.ico", sizes=[(16, 16), (32, 32), (48, 48)], append_images=koot[:2])


if __name__ == "__main__":
    main()
