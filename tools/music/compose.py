"""
Original instrumental wedding music, synthesised from scratch (no samples, no
third-party recordings), so it is free of copyright claims.

Tracks (raga-based, Sa = C#):
  basuri-yaman    - bansuri-like flute over tanpura, slow and serene (Raag Yaman)
  sitar-bhoopali  - plucked sitar-like melody + tanpura + soft tabla (Raag Bhoopali)
  santoor-utsav   - bright santoor arpeggios + tabla, festive (Raag Desh / Khamaj feel)
  shehnai-mangal  - shehnai-like reed melody, auspicious opening feel (Raag Bhoopali/Shuddha Kalyan)
"""
import sys
import numpy as np
import lameenc

SR = 44100
SA = 277.18  # C#4
RATIO = {'S': 1, 'r': 16/15, 'R': 9/8, 'g': 6/5, 'G': 5/4, 'm': 4/3, 'M': 45/32,
         'P': 3/2, 'd': 8/5, 'D': 5/3, 'n': 9/5, 'N': 15/8}
rng = np.random.default_rng(11)


def freq(note):
    """'S' middle, 'S.' lower octave, "S'" upper octave."""
    base = RATIO[note[0]] * SA
    return base * (2 ** note.count("'")) / (2 ** note.count('.'))


def t_axis(dur):
    return np.arange(int(dur * SR)) / SR


def adsr(n, a=0.01, r=0.05):
    env = np.ones(n)
    na, nr = max(1, int(a * SR)), max(1, int(r * SR))
    env[:na] = np.linspace(0, 1, na)
    env[-nr:] *= np.linspace(1, 0, nr)
    return env


def pluck(f, dur, bright=1.0, decay=1.6, buzz=0.0, harmonics=14):
    """Plucked string: harmonics decaying faster as they go up; optional jawari buzz."""
    t = t_axis(dur)
    out = np.zeros_like(t)
    for h in range(1, harmonics + 1):
        if f * h > 9000:
            break
        amp = (1 / h ** (1.1 / bright)) * (1 + buzz * (h > 3) * (h % 2 == 0))
        k = decay * (1 + 0.35 * h / bright)
        detune = 1 + 0.0008 * h * h * 0.02
        out += amp * np.exp(-k * t) * np.sin(2 * np.pi * f * h * detune * t + rng.uniform(0, 6.28))
    return out * adsr(len(t), 0.003, 0.03)


def flute(f, dur, f_prev=None, vib=5.2):
    """Bansuri: near-sine with soft overtones, breath noise, delayed vibrato, meend from f_prev."""
    t = t_axis(dur)
    n = len(t)
    glide = np.ones(n) * f
    if f_prev:
        g = min(n, int(0.09 * SR))
        glide[:g] = np.geomspace(f_prev, f, g)
    vib_depth = np.clip((t - 0.25) / 0.5, 0, 1) * 0.006
    inst = glide * (1 + vib_depth * np.sin(2 * np.pi * vib * t))
    phase = 2 * np.pi * np.cumsum(inst) / SR
    tone = np.sin(phase) + 0.18 * np.sin(2 * phase) + 0.06 * np.sin(3 * phase)
    noise = rng.normal(0, 1, n)
    noise = np.convolve(noise, np.ones(48) / 48, mode='same')  # soft breath (low-passed)
    env = adsr(n, 0.06, min(0.12, dur / 3)) * (0.9 + 0.1 * np.sin(np.pi * t / max(dur, 0.01)))
    return (tone * 0.85 + noise * 0.025 * (1 + np.exp(-t * 8) * 3)) * env  # breath mostly at the attack


def shehnai(f, dur, f_prev=None):
    """Double-reed: bright odd/even harmonics, quick vibrato, nasal formant."""
    t = t_axis(dur)
    n = len(t)
    glide = np.ones(n) * f
    if f_prev:
        g = min(n, int(0.07 * SR))
        glide[:g] = np.geomspace(f_prev, f, g)
    inst = glide * (1 + np.clip((t - 0.2) / 0.4, 0, 1) * 0.008 * np.sin(2 * np.pi * 6.0 * t))
    phase = 2 * np.pi * np.cumsum(inst) / SR
    amps = [1, 0.75, 0.62, 0.48, 0.35, 0.26, 0.18, 0.12, 0.08]
    tone = sum(a * np.sin((i + 1) * phase) for i, a in enumerate(amps))
    return tone * adsr(n, 0.04, min(0.1, dur / 3)) * 0.45


def tanpura(total, cycle=3.2):
    """Classic P - S' - S' - S. cycle, long-ringing buzzy strings."""
    out = np.zeros(int(total * SR) + SR * 6)
    notes = ['P.', 'S', 'S', 'S.']
    step = cycle / 4
    tt = 0.0
    i = 0
    while tt < total:
        s = pluck(freq(notes[i % 4]) / 2 if notes[i % 4] != 'S.' else freq('S.') / 2,
                  5.5, bright=1.6, decay=0.55, buzz=0.9, harmonics=22)
        a = int(tt * SR)
        out[a:a + len(s)] += s * 0.55
        tt += step
        i += 1
    return out[:int(total * SR)]


def tabla(total, bpm, pattern, vol=0.35):
    """Soft synthetic tabla: 'D' dha (bass+ring), 'N' na (ring), 'T' ti (tap), 'G' ge (bass), '-' rest."""
    out = np.zeros(int(total * SR) + SR)
    beat = 60 / bpm / 2  # pattern in half-beats
    tt, i = 0.0, 0
    while tt < total:
        c = pattern[i % len(pattern)]
        a = int(tt * SR)
        if c in 'DG':
            t = t_axis(0.5)
            fb = 70 + 40 * np.exp(-t * 18)
            bass = np.sin(2 * np.pi * np.cumsum(fb) / SR) * np.exp(-t * 7)
            out[a:a + len(t)] += bass * 0.9 * vol
        if c in 'DN':
            t = t_axis(0.35)
            ring = (np.sin(2 * np.pi * SA * t) + 0.5 * np.sin(2 * np.pi * SA * 2.01 * t)) * np.exp(-t * 14)
            out[a:a + len(t)] += ring * 0.5 * vol
        if c == 'T':
            t = t_axis(0.08)
            out[a:a + len(t)] += rng.normal(0, 1, len(t)) * np.exp(-t * 60) * 0.25 * vol
        tt += beat
        i += 1
    return out[:int(total * SR)]


def render_melody(seq, bpm, voice, start=0.0, legato=1.0):
    beat = 60 / bpm
    total = start + sum(d for _, d in seq) * beat + 3
    out = np.zeros(int(total * SR))
    tt, prev = start, None
    for note, d in seq:
        dur = d * beat
        if note != '-':
            f = freq(note)
            if voice == 'flute':
                s = flute(f, dur * legato + 0.05, prev)
            elif voice == 'shehnai':
                s = shehnai(f, dur * legato + 0.05, prev)
            elif voice == 'sitar':
                s = pluck(f, max(dur, 1.2) + 0.8, bright=1.3, decay=1.3, buzz=0.5, harmonics=18) * 0.8
            else:  # santoor
                s = pluck(f, max(dur, 0.9) + 0.6, bright=2.2, decay=2.2, harmonics=10) * 0.55
            a = int(tt * SR)
            s = s[:len(out) - a]
            out[a:a + len(s)] += s
            prev = f
        tt += dur
    return out


def reverb(x, seconds=2.2, wet=0.28):
    n = int(seconds * SR)
    t = np.arange(n) / SR
    ir = rng.normal(0, 1, n) * np.exp(-t * 3.2)
    ir[0] = 0
    ir /= np.sqrt(np.sum(ir ** 2))
    size = 1 << int(np.ceil(np.log2(len(x) + n)))
    y = np.fft.irfft(np.fft.rfft(x, size) * np.fft.rfft(ir, size), size)[:len(x)]
    return x * (1 - wet) + y * wet


def finish(mono, name, fade=2.0):
    mono = reverb(mono)
    n = len(mono)
    f = int(fade * SR)
    mono[:int(0.4 * SR)] *= np.linspace(0, 1, int(0.4 * SR))
    mono[-f:] *= np.linspace(1, 0, f)
    mono /= np.max(np.abs(mono)) / 0.85
    d = int(0.011 * SR)  # light stereo widening
    left = mono
    right = np.concatenate([np.zeros(d), mono[:-d]]) * 0.92 + mono * 0.08
    pcm = (np.stack([left, right], axis=1) * 32767).astype(np.int16)
    enc = lameenc.Encoder()
    enc.set_bit_rate(112)
    enc.set_in_sample_rate(SR)
    enc.set_channels(2)
    enc.set_quality(2)
    data = enc.encode(pcm.tobytes()) + enc.flush()
    open(f'{OUT}/{name}.mp3', 'wb').write(data)
    print(name, f'{n / SR:.1f}s', f'{len(data) / 1024:.0f} KB')


def mix(*parts):
    n = max(len(p) for p, _ in parts)
    out = np.zeros(n)
    for p, v in parts:
        out[:len(p)] += p * v
    return out


def phrase(text):
    """'S:2 R:1 G:1' -> [('S',2),('R',1),('G',1)]"""
    return [(tok.split(':')[0], float(tok.split(':')[1])) for tok in text.split()]


# ---------------- Compositions ----------------
def basuri_yaman():
    m = phrase("""
        -:2 N.:1 R:1 G:2 R:1 S:1 N.:1 D.:1 N.:2 -:2
        N.:1 R:1 G:1 M:1 P:3 -:1 M:1 G:1 R:1 G:1 R:1 S:3 -:2
        G:1 M:1 D:1 N:1 S':3 -:1 N:1 D:1 P:2 M:1 G:1 M:1 P:4 -:2
        P:1 D:1 N:1 R':1 S':2 N:1 D:1 P:2 -:1 M:1 G:1 R:1 S:1 N.:1 R:4 -:2
        N.:1 R:1 G:1 M:1 D:1 N:1 S':2 R':1 G':1 R':2 S':1 N:1 D:1 P:1 M:1 G:1 R:1 S:6 -:2
        G:1 M:1 P:1 D:1 N:2 D:1 P:1 M:2 G:1 R:1 G:3 -:1 N.:1 R:1 S:6
    """)
    mel = render_melody(m, 64, 'flute', start=3.2)
    tan = tanpura(len(mel) / SR)
    return mix((tan, 0.35), (mel, 0.75))


def sitar_bhoopali():
    m = phrase("""
        S:1 R:1 G:2 R:1 S:1 D.:2 S:1 R:1 G:1 P:1 G:2 R:2
        G:1 P:1 D:1 S':1 D:1 P:1 G:2 P:1 G:1 R:1 S:1 R:1 D.:1 S:2
        G:1 G:1 P:1 D:1 S':2 S':1 R':1 G':1 R':1 S':1 D:1 P:2 G:2
        D:1 P:1 G:1 R:1 G:1 P:1 D:1 S':1 R':1 S':1 D:1 P:1 G:1 R:1 S:2
        G:1 R:1 S:1 D.:1 S:1 R:1 G:1 P:1 D:1 P:1 G:1 R:1 S:4
        S:1 R:1 G:2 P:1 D:1 S':2 D:1 P:1 G:1 R:1 G:2 S:2 R:1 S:1 D.:1 S:3
    """)
    mel = render_melody(m, 92, 'sitar', start=3.0)
    total = len(mel) / SR
    tan = tanpura(total)
    tab = tabla(total, 92, 'D-NTD-N-T-NTD-N-', vol=0.3)
    tab[:int(3.0 * SR)] = 0
    return mix((tan, 0.32), (mel, 0.75), (tab, 0.55))


def santoor_utsav():
    # Arpeggiated runs (santoor style): quick notes with doubled strikes.
    runs = """
        S:.5 R:.5 M:.5 P:.5 N:1 S':1 N:.5 D:.5 P:.5 M:.5 G:1 R:1
        R:.5 M:.5 P:.5 N:.5 S':1 R':1 S':.5 N:.5 D:.5 P:.5 M:1 P:1
        M:.5 P:.5 N:.5 S':.5 R':.5 M':.5 R':.5 S':.5 N:1 D:.5 P:.5 M:1 G:.5 R:.5
        S:.5 R:.5 M:.5 P:.5 N:.5 S':.5 N:.5 D:.5 P:1 M:.5 G:.5 R:1 S:1
    """
    m = phrase(runs * 2 + "R:.5 M:.5 P:.5 N:.5 S':2 S':.5 S':.5 S':2 -:1")
    mel = render_melody(m, 116, 'santoor', start=2.0)
    echo = np.concatenate([np.zeros(int(60 / 116 / 4 * SR)), mel])[:len(mel)] * 0.35  # santoor shimmer
    total = len(mel) / SR
    tan = tanpura(total, cycle=2.4)
    tab = tabla(total, 116, 'DGNTNTDGNNTDGNTN', vol=0.32)
    tab[:int(2.0 * SR)] = 0
    return mix((tan, 0.25), (mel, 0.8), (echo, 0.6), (tab, 0.6))


def shehnai_mangal():
    m = phrase("""
        -:1 S:2 R:1 G:1 P:3 G:1 R:1 S:1 R:2 -:1
        G:1 P:1 D:1 S':3 D:1 P:1 G:1 P:2 G:1 R:1 S:3 -:1
        P.:1 D.:1 S:1 R:1 G:2 P:1 G:1 D:1 P:1 G:1 R:1 S:4 -:1
        G:1 P:1 D:1 S':1 R':2 S':1 D:1 S':1 D:1 P:1 G:1 R:1 G:1 P:1 G:1 R:1 S:6
    """)
    mel = render_melody(m, 72, 'shehnai', start=3.0)
    total = len(mel) / SR
    tan = tanpura(total)
    tab = tabla(total, 72, 'D--ND-T-D--NT-N-', vol=0.25)
    tab[:int(3.0 * SR)] = 0
    return mix((tan, 0.4), (mel, 0.7), (tab, 0.5))


OUT = sys.argv[1]
TRACKS = {'basuri-yaman': basuri_yaman, 'sitar-bhoopali': sitar_bhoopali, 'santoor-utsav': santoor_utsav, 'shehnai-mangal': shehnai_mangal}
for name in (sys.argv[2:] or TRACKS):
    finish(TRACKS[name](), name)
