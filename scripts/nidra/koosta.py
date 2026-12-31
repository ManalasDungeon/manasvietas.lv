"""Koostaa Yoga Nidra -harjoituksen: Piper-puhe (fi_FI harri medium) + tauot + äänimaljat + hiljainen tausta.

Ajo: python3 koosta.py [lv|fi] [tavoite_min]   → yoga-nidra-<kieli>.wav ja .mp3 (lv: Aivars, fi: Harri)
Puhe hidastetaan (length_scale) ja lauseiden väliin jätetään hengitystilaa (sentence_silence).
Pitkiä taukoja (>= 8 s) venytetään tai lyhennetään samassa suhteessa, kunnes kokonaiskesto on tavoite.
"""
import subprocess
import sys
import wave
from pathlib import Path

import numpy as np
from piper_tts import PiperVoice, SynthesisConfig

KIELI = sys.argv[1] if len(sys.argv) > 1 else "lv"
if KIELI == "lv":
    from kasikirjoitus_lv import OSAT
    MALLI, NIMI = "lv_LV-aivars-medium.onnx", "Joga nidra – ceļojums dziļā atpūtā"
else:
    from kasikirjoitus import OSAT
    MALLI, NIMI = "fi_FI-harri-medium.onnx", "Yoga Nidra – matka syvään lepoon"

KANSIO = Path(__file__).parent
SR = 22050
TAVOITE = float(sys.argv[2]) * 60 if len(sys.argv) > 2 else 20 * 60
voice = PiperVoice.load(str(KANSIO / "aani" / MALLI))
CFG = SynthesisConfig(length_scale=1.32, noise_scale=0.45, noise_w_scale=0.5, sentence_silence=0.9, volume=0.9)


def puhu(teksti: str) -> np.ndarray:
    osat = [np.frombuffer(c.audio_int16_bytes, dtype=np.int16) for c in voice.synthesize(teksti, syn_config=CFG)]
    x = np.concatenate(osat).astype(np.float32) / 32768.0
    # pehmeät reunat (ei napsahduksia)
    n = min(len(x) // 4, int(0.015 * SR))
    if n > 0:
        x[:n] *= np.linspace(0, 1, n)
        x[-n:] *= np.linspace(1, 0, n)
    return x


def malja(iskuja: int) -> np.ndarray:
    """Äänimalja kuten Pranayama-sivulla: f0 220 Hz, osasävelet 1 / 2.76 / 5.4 / 8.93, huojunta, pitkä häipyminen."""
    kesto = 9.0
    t = np.arange(int(kesto * SR)) / SR
    def isku() -> np.ndarray:
        y = np.zeros_like(t)
        for suhde, vaim, voima in [(1, 7.0, 1.0), (2.76, 4.5, .5), (5.4, 2.6, .25), (8.93, 1.5, .12)]:
            f = 220 * suhde
            env = np.exp(-t / (vaim * 0.9)) * (1 - np.exp(-t / 0.006))
            y += voima * env * (np.sin(2 * np.pi * f * t) + np.sin(2 * np.pi * (f + 0.7 * suhde) * t)) / 2
        return y
    y = isku()
    if iskuja >= 2:
        siirto = int(3.5 * SR)
        y2 = np.zeros(len(y) + siirto)
        y2[:len(y)] += y
        y2[siirto:] += 0.7 * isku()
        y = y2
    return 0.16 * y / np.max(np.abs(y))


# 1) puhe ja tauot
palat = []   # (ääni, tauko, onko_pitkä)
for teksti, arvo in OSAT:
    if teksti == "MALJA":
        palat.append((malja(int(arvo)), 1.5, False))
    else:
        palat.append((puhu(teksti), float(arvo), float(arvo) >= 8))
aani_s = sum(len(a) for a, _, _ in palat) / SR
lyhyet = sum(p for _, p, pitka in palat if not pitka)
pitkat = sum(p for _, p, pitka in palat if pitka)
kerroin = max(0.5, (TAVOITE - aani_s - lyhyet) / pitkat)
print(f"puhe+maljat {aani_s/60:.1f} min, lyhyet tauot {lyhyet/60:.1f} min, pitkät {pitkat/60:.1f} min → kerroin {kerroin:.2f}")

y = [np.zeros(int(1.5 * SR), dtype=np.float32)]
for a, p, pitka in palat:
    y.append(a.astype(np.float32))
    y.append(np.zeros(int((p * kerroin if pitka else p) * SR), dtype=np.float32))
y = np.concatenate(y)

# 2) hiljainen tausta: suodatettu ruskea kohina, hitaasti aaltoileva (kuin kaukainen meri), alussa ja lopussa häivytys
from scipy.signal import butter, lfilter
rng = np.random.default_rng(7)
kohina = lfilter([1.0], [1.0, -0.997], rng.standard_normal(len(y)))   # vuotava integraattori = ruskea kohina ilman ajautumista
kohina = lfilter(*butter(2, 600 / (SR / 2)), kohina)                    # pehmeä, matala kohina
kohina = (kohina / (np.sqrt(np.mean(kohina ** 2)) + 1e-12)).astype(np.float32)   # rms = 1
aalto = 0.55 + 0.45 * np.sin(2 * np.pi * np.arange(len(y)) / SR / 11.0)  # 11 s aaltoilu, kuin hengitys tai laine
h = np.minimum(1, np.minimum(np.arange(len(y)), len(y) - np.arange(len(y))) / (6 * SR))
y = y + 10 ** (-46 / 20) * kohina * aalto * h                            # n. -46 dBFS rms: kuuluu hiljaa taukojen aikana

# 3) huippujen rajaus ja tallennus
y = np.clip(y / max(1.0, np.max(np.abs(y)) / 0.95), -1, 1)
wav = KANSIO / f"yoga-nidra-{KIELI}.wav"
with wave.open(str(wav), "wb") as w:
    w.setnchannels(1); w.setsampwidth(2); w.setframerate(SR)
    w.writeframes((y * 32767).astype(np.int16).tobytes())
print(f"kesto {len(y)/SR/60:.2f} min")
mp3 = KANSIO / f"yoga-nidra-{KIELI}.mp3"
subprocess.run(["ffmpeg", "-y", "-loglevel", "error", "-i", str(wav), "-af", "loudnorm=I=-20:TP=-2:LRA=11",
                "-ar", "44100", "-ac", "1", "-c:a", "libmp3lame", "-b:a", "96k",
                "-metadata", f"title={NIMI}", "-metadata", "artist=Manās vietās", str(mp3)], check=True)
print(mp3, mp3.stat().st_size // 1024, "kt")
