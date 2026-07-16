# Organizer Solutions

There are no fake flags in this pack. Each solvable challenge has one real flag only.

## 01_easy_first_letters

Read the first character of every line in `letter.txt`.

Flag: `0xV01D{FIRST_LETTERS_NEVER_LIE}`

## 02_easy_hidden_archive

List hidden entries inside `bundle.zip`, then read `.answer.txt`.

Example:

```powershell
python -m zipfile -l bundle.zip
python -m zipfile -e bundle.zip out
Get-Content out/.answer.txt
```

Flag: `0xV01D{HIDDEN_FILES_ARE_STILL_FILES}`

## 03_easy_image_tail

Read printable bytes appended after the PNG data.

Example:

```powershell
Select-String -Path poster.png -Pattern "0xV01D{" -Encoding Latin1
```

Flag: `0xV01D{PNG_ENDS_BUT_DATA_STAYS}`

## 04_medium_lsb_canvas

Skip the PPM header, read the least significant bit of each pixel byte, group bits into bytes, and stop at the null byte.

Reference solver:

```python
from pathlib import Path
data = Path("canvas.ppm").read_bytes()
start = data.find(b"\n255\n") + len(b"\n255\n")
bits = [b & 1 for b in data[start:]]
out = bytearray()
for i in range(0, len(bits), 8):
    byte = 0
    for bit in bits[i:i+8]:
        byte = (byte << 1) | bit
    if byte == 0:
        break
    out.append(byte)
print(out.decode())
```

Flag: `0xV01D{LSB_PIXELS_TELL_STORIES}`

## 05_medium_dns_breadcrumbs

Extract DNS query names in packet order. Concatenate the first label of each query, then hex-decode it.

Reference solver:

```python
from pathlib import Path
data = Path("capture.pcap").read_bytes()
chunks = []
i = 24
while i < len(data):
    incl = int.from_bytes(data[i+8:i+12], "little")
    pkt = data[i+16:i+16+incl]
    ip_start = 14
    ihl = (pkt[ip_start] & 0x0f) * 4
    dns_start = ip_start + ihl + 8
    j = dns_start + 12
    labels = []
    while pkt[j] != 0:
        ln = pkt[j]
        j += 1
        labels.append(pkt[j:j+ln].decode())
        j += ln
    chunks.append(labels[0])
    i += 16 + incl
print(bytes.fromhex("".join(chunks)).decode())
```

Flag: `0xV01D{DNS_LABELS_ARE_LOUD}`

## 06_medium_morse_static

Decode the WAV as Morse. It says:

```text
0X V01D MORSE MAKES NOISE
```

Normalize the prefix to `0xV01D`, then convert the remaining words into the underscore-separated flag body.

Flag: `0xV01D{MORSE_MAKES_NOISE}`

## 07_hard_git_fossil

Inspect the Git history and show the older version of `daily_note.txt`.

Example:

```powershell
Set-Location repo
git log --oneline -- daily_note.txt
git show HEAD~1:daily_note.txt
```

Flag: `0xV01D{HISTORY_REMEMBERS}`

## 08_hard_polyglot_stack

Find the embedded ZIP data inside `polyglot.png`, extract `payload.bin`, then XOR every byte with `0x42`.

Reference solver:

```python
from pathlib import Path
data = Path("polyglot.png").read_bytes()
start = data.index(b"PK\x03\x04")
Path("embedded.zip").write_bytes(data[start:])
```

Then extract `embedded.zip`, and:

```python
from pathlib import Path
print(bytes(b ^ 0x42 for b in Path("payload.bin").read_bytes()).decode())
```

Flag: `0xV01D{POLYGLOT_FILES_CAN_SING}`

## 09_hard_entropy_sandwich

Brute-force a one-byte XOR key against each offset until the decoded bytes look like a zlib stream, then decompress.

Reference solver:

```python
from pathlib import Path
import zlib
data = Path("artifact.bin").read_bytes()
for offset in range(len(data)):
    for key in range(256):
        candidate = bytes(b ^ key for b in data[offset:offset+128])
        if not candidate.startswith((b"\x78\x01", b"\x78\x9c", b"\x78\xda")):
            continue
        try:
            decoded = zlib.decompress(bytes(b ^ key for b in data[offset:]))
        except zlib.error:
            continue
        print(decoded.decode(errors="ignore"))
        raise SystemExit
```

Flag: `0xV01D{XOR_ZLIB_LAYER_CAKE}`

## 10_impossible_missing_pad

This one is impossible by design. `vault.bin` is the real flag XORed with a one-time pad, and the pad is intentionally absent from participant files. The SHA-256 in `commitment.json` only proves the organizer answer, it does not allow recovery.

Organizer-only flag: `0xV01D{IMPOSSIBLE_WITHOUT_THE_PAD_7Q4N9X2R}`
