#!/usr/bin/env python3
# Ajo: python3 scripts/logo.py (tarvitsee @fontsource/manrope 800 -tiedostot polussa P; tulokset /tmp/logo/out → kopioi juureen ja images/logo/)
# Manās vietās -logo: kartan nasta + Auseklis (mallikuvan mukaan), sanamerkki Manrope 800 (SIL OFL) poluiksi
from fontTools.ttLib import TTFont
from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.transformPen import TransformPen
import io
P='/tmp/logo/package/files/'
fa=TTFont(P+'manrope-latin-800-normal.woff2'); fb=TTFont(P+'manrope-latin-ext-800-normal.woff2')
VIINI='#7A1D2B'; YO='#152238'; KULTA='#E59F38'; VIHREA='#2A5A44'; PAPERI='#F7F6F4'
def teksti(s, x, y, koko, vari):
    out=[]; upm=fa['head'].unitsPerEm; sk=koko/upm
    for ch in s:
        f=fa if ord(ch) in fa.getBestCmap() else fb
        g=f.getBestCmap()[ord(ch)]; gs=f.getGlyphSet()
        pen=SVGPathPen(gs); tp=TransformPen(pen,(sk,0,0,-sk,x,y)); gs[g].draw(tp)
        d=pen.getCommands()
        if d: out.append(d)
        x+=f['hmtx'][g][0]*sk
    return f'<path fill="{vari}" d="{" ".join(out)}"/>', x
AUS="M-26,-11 L-11,-11 L-11,-26 L0,-15 L11,-26 L11,-11 L26,-11 L15,0 L26,11 L11,11 L11,26 L0,15 L-11,26 L-11,11 L-26,11 L-15,0 Z"
def merkki(yks=False, valk=None):
    """Nasta 100 × 120 -ruudussa. yks=True: favicon-versio (vain tähti, paksummat muodot). valk: yksivärinen."""
    v, y, w = (valk, 'none', valk) if valk else (VIINI, YO, '#fff')
    o=f'<path fill="{v}" d="M50,116 L15.78,73.66 A44,44 0 1 1 84.22,73.66 Z"/>'
    if valk:
        o+=f'<path fill="none" stroke="{v}" d=""/>'
    else:
        o+=f'<path fill="{y}" d="M50,106.5 L20.4,69.5 A38,38 0 1 1 79.6,69.5 Z"/>'
    if yks:
        o+=f'<path fill="{w if not valk else PAPERI}" transform="translate(50 46) scale(1.24)" d="{AUS}"/>'
    else:
        tahti = w if not valk else PAPERI
        sisa = v
        # nauhamainen Auseklis: valkoinen – viini – valkoinen – viininen ydin (mallikuvan sisäkkäiset tähdet)
        o+=f'<path fill="{tahti}" transform="translate(50 46) scale(1.2)" d="{AUS}"/>'
        o+=f'<path fill="{sisa}" transform="translate(50 46) scale(.84)" d="{AUS}"/>'
        o+=f'<path fill="{tahti}" transform="translate(50 46) scale(.62)" d="{AUS}"/>'
        o+=f'<path fill="{sisa}" transform="translate(50 46) scale(.26)" d="{AUS}"/>'
    return o
def svg(vb, sisalto, title=None):
    t=f'<title>{title}</title>' if title else ''
    return f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="{vb}"{" role=\"img\"" if title else ""}>{t}{sisalto}</svg>\n'
# merkki ja favicon
open('/tmp/logo/out/logo-merkki.svg','w').write(svg('0 0 100 120', merkki(), 'Manās vietās'))
open('/tmp/logo/out/favicon.svg','w').write(svg('-10 0 120 120', merkki(yks=True)))
# vaakalogo: merkki + kaksi riviä
def logo(fg, lv, mk, tag=None, nimi='logo'):
    k=58
    r1,x1=teksti('manās', 126, 62, k, fg)
    r2a,x2=teksti('vietās', 126, 122, k, fg)
    r2b,x3=teksti('.lv', x2, 122, k, lv)
    leveys=max(x1,x3)+6; korkeus=140
    extra=''
    if tag:
        tr,xt=teksti(tag, 128, 160, 17.5, fg); extra=tr; korkeus=172; leveys=max(leveys, xt+6)
    sis=f'<g transform="translate(0 8) scale(1.0)">{mk}</g>'+r1+r2a+r2b+extra
    open(f'/tmp/logo/out/{nimi}.svg','w').write(svg(f'0 0 {leveys:.0f} {korkeus}', sis, 'Manās vietās'))
logo(YO, VIINI, merkki(), nimi='logo')
logo(YO, VIINI, merkki(), tag='Latvijas vietu un atklājumu ceļvedis', nimi='logo-iskulause')
logo('#fff', '#fff', merkki(valk=None).replace(VIINI,'#fff',1), nimi='logo-tumma')

# sovelluskuvakkeet: merkki paperinvärisellä pohjalla (maskable: merkki turva-alueen sisällä)
open('/tmp/logo/out/kuvake.svg','w').write(svg('0 0 160 160', f'<rect width="160" height="160" fill="{PAPERI}"/><g transform="translate(35 17) scale(.9 .9) translate(-10 0)">'+merkki()+'</g>'))
open('/tmp/logo/out/kuvake-maskable.svg','w').write(svg('0 0 160 160', f'<rect width="160" height="160" fill="{PAPERI}"/><g transform="translate(48 34) scale(.64)">'+merkki()+'</g>'))
