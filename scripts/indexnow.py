#!/usr/bin/env python3
"""IndexNow-ilmoitus: kertoo Bingille ja Yandexille (api.indexnow.org) sivukarttojen osoitteet kerralla.

Avain on julkinen tiedosto sivuston juuressa (<avain>.txt), jonka hakukoneet tarkistavat.
Aja uuden sisällön jälkeen, kun muutos on jo palvelimella:

    python3 scripts/indexnow.py            # ilmoita kaikki sivukarttojen osoitteet
    python3 scripts/indexnow.py --kuiva    # näytä vain, mitä lähetettäisiin
    python3 scripts/indexnow.py URL [URL…] # ilmoita vain nämä osoitteet

Vain vakiokirjasto; toimii omalla koneella ja palvelimen päätteessä.
"""
import json
import sys
import urllib.request
import xml.etree.ElementTree as ET

HOST = 'xn--mansviets-7bbf.lv'
AVAIN = 'b548368f33a64238b97050708e85f19f'
SIVUKARTAT = [f'https://{HOST}/sitemap.xml', f'https://{HOST}/vitrupe/sitemap.xml']
RAJAPINTA = 'https://api.indexnow.org/indexnow'
NS = {'s': 'http://www.sitemaps.org/schemas/sitemap/0.9', 'x': 'http://www.w3.org/1999/xhtml'}


def hae(url: str) -> bytes:
    req = urllib.request.Request(url, headers={'User-Agent': 'manasvietas-indexnow/1.0'})
    with urllib.request.urlopen(req, timeout=30) as r:
        return r.read()


def sivukartan_osoitteet() -> list[str]:
    """<loc> ja kieliversioiden xhtml:link-osoitteet, vain omalta sivustolta, kukin kerran."""
    nahty: dict[str, None] = {}
    for kartta in SIVUKARTAT:
        juuri = ET.fromstring(hae(kartta))
        for loc in juuri.iterfind('.//s:loc', NS):
            nahty.setdefault((loc.text or '').strip(), None)
        for alt in juuri.iterfind('.//x:link', NS):
            nahty.setdefault(alt.get('href', '').strip(), None)
    return [u for u in nahty if u.startswith(f'https://{HOST}/')]


def main() -> int:
    argit = [a for a in sys.argv[1:] if not a.startswith('--')]
    kuiva = '--kuiva' in sys.argv
    osoitteet = argit or sivukartan_osoitteet()
    osoitteet = [u for u in osoitteet if u.startswith(f'https://{HOST}/')][:10000]   # IndexNow: enintään 10 000 kerralla
    if not osoitteet:
        print('Ei ilmoitettavia osoitteita.')
        return 1
    print(f'{len(osoitteet)} osoitetta')
    if kuiva:
        print('\n'.join(osoitteet))
        return 0
    runko = json.dumps({'host': HOST, 'key': AVAIN, 'keyLocation': f'https://{HOST}/{AVAIN}.txt',
                        'urlList': osoitteet}).encode()
    req = urllib.request.Request(RAJAPINTA, data=runko, method='POST',
                                 headers={'Content-Type': 'application/json; charset=utf-8'})
    try:
        with urllib.request.urlopen(req, timeout=30) as r:
            print(f'IndexNow vastasi {r.status}: {"vastaanotettu" if r.status in (200, 202) else "tarkista"}')
            return 0
    except urllib.error.HTTPError as e:
        selitys = {400: 'virheellinen pyyntö', 403: 'avainta ei löytynyt sivustolta (onko avaintiedosto jo palvelimella?)',
                   422: 'osoitteet eivät kuulu sivustolle', 429: 'liian monta pyyntöä, yritä myöhemmin'}
        print(f'IndexNow vastasi {e.code}: {selitys.get(e.code, e.reason)}')
        return 1


if __name__ == '__main__':
    sys.exit(main())
