# 0xV01D MISC Challenge Writeups

These are organizer writeups for the 10 uploaded MISC challenges.

All real flags use this exact format:

```text
0xV01D{......}
```

There are no fake flags in the challenge files.

## 01 - Quiet Note

Difficulty: Easy

Public challenge name: Quiet Note

Original local folder: `01_easy_first_letters`

File: `letter.txt`

Flag:

```text
0xV01D{FIRST_LETTERS_NEVER_LIE}
```

Solution:

1. Open `letter.txt`.
2. Read the first character of every line from top to bottom.
3. Join those characters into one string.
4. The result is the complete flag.

PowerShell:

```powershell
$lines = Get-Content .\letter.txt
($lines | ForEach-Object { $_[0] }) -join ''
```

## 02 - Sealed Bundle

Difficulty: Easy

Public challenge name: Sealed Bundle

Original local folder: `02_easy_hidden_archive`

File: `bundle.zip`

Flag:

```text
0xV01D{HIDDEN_FILES_ARE_STILL_FILES}
```

Solution:

1. List every file inside `bundle.zip`, including hidden-looking names.
2. Extract the archive.
3. Read `.answer.txt`.

PowerShell:

```powershell
python -m zipfile -l .\bundle.zip
python -m zipfile -e .\bundle.zip .\out
Get-Content .\out\.answer.txt
```

## 03 - Poster Drop

Difficulty: Easy

Public challenge name: Poster Drop

Original local folder: `03_easy_image_tail`

File: `poster.png`

Flag:

```text
0xV01D{PNG_ENDS_BUT_DATA_STAYS}
```

Solution:

1. The PNG image is valid.
2. Search the file bytes for the flag format.
3. The flag is appended after the PNG image data.

PowerShell:

```powershell
Select-String -Path .\poster.png -Pattern "0xV01D{" -Encoding Latin1
```

## 04 - Canvas Drift

Difficulty: Medium

Public challenge name: Canvas Drift

Original local folder: `04_medium_lsb_canvas`

File: `canvas.ppm`

Flag:

```text
0xV01D{LSB_PIXELS_TELL_STORIES}
```

Solution:

1. Parse the PPM header.
2. Start reading bytes after the `255` max-value line.
3. Take the least significant bit from each pixel byte.
4. Group bits into bytes.
5. Stop at the first null byte.

Python:

```python
from pathlib import Path

data = Path("canvas.ppm").read_bytes()
start = data.find(b"\n255\n") + len(b"\n255\n")
bits = [byte & 1 for byte in data[start:]]

out = bytearray()
for i in range(0, len(bits), 8):
    value = 0
    for bit in bits[i:i + 8]:
        value = (value << 1) | bit
    if value == 0:
        break
    out.append(value)

print(out.decode())
```

## 05 - Night Traffic

Difficulty: Medium

Public challenge name: Night Traffic

Original local folder: `05_medium_dns_breadcrumbs`

File: `capture.pcap`

Flag:

```text
0xV01D{DNS_LABELS_ARE_LOUD}
```

Solution:

1. Open the PCAP.
2. Extract DNS query names in packet order.
3. Take the first label of each query.
4. Concatenate those labels.
5. Hex-decode the combined string.

Python:

```python
from pathlib import Path

data = Path("capture.pcap").read_bytes()
chunks = []
i = 24

while i < len(data):
    incl_len = int.from_bytes(data[i + 8:i + 12], "little")
    packet = data[i + 16:i + 16 + incl_len]

    ip_start = 14
    ihl = (packet[ip_start] & 0x0f) * 4
    dns_start = ip_start + ihl + 8
    q = dns_start + 12

    labels = []
    while packet[q] != 0:
        length = packet[q]
        q += 1
        labels.append(packet[q:q + length].decode())
        q += length

    chunks.append(labels[0])
    i += 16 + incl_len

print(bytes.fromhex("".join(chunks)).decode())
```

## 06 - Static Room

Difficulty: Medium

Public challenge name: Static Room

Original local folder: `06_medium_morse_static`

File: `signal.wav`

Flag:

```text
0xV01D{MORSE_MAKES_NOISE}
```

Solution:

1. Decode the WAV as Morse code.
2. The decoded message is:

```text
0X V01D MORSE MAKES NOISE
```

3. Normalize the prefix to `0xV01D`.
4. Put the remaining words inside braces with underscores.

Final flag:

```text
0xV01D{MORSE_MAKES_NOISE}
```

## 07 - Release Echo

Difficulty: Hard

Public challenge name: Release Echo

Original local folder: `07_hard_git_fossil`

File: `repo/`

Flag:

```text
0xV01D{HISTORY_REMEMBERS}
```

Solution:

1. Enter the extracted `repo` directory.
2. Inspect the Git history.
3. Show the older version of `daily_note.txt`.

PowerShell:

```powershell
Set-Location .\repo
git log --oneline -- daily_note.txt
git show HEAD~1:daily_note.txt
```

## 08 - Glass Parcel

Difficulty: Hard

Public challenge name: Glass Parcel

Original local folder: `08_hard_polyglot_stack`

File: `polyglot.png`

Flag:

```text
0xV01D{POLYGLOT_FILES_CAN_SING}
```

Solution:

1. Locate the embedded ZIP signature inside `polyglot.png`.
2. Write everything from the ZIP signature to a new ZIP file.
3. Extract `payload.bin`.
4. XOR every byte of `payload.bin` with `0x42`.

Python:

```python
from pathlib import Path
from zipfile import ZipFile

data = Path("polyglot.png").read_bytes()
zip_start = data.index(b"PK\x03\x04")
Path("embedded.zip").write_bytes(data[zip_start:])

with ZipFile("embedded.zip") as zf:
    payload = zf.read("payload.bin")

print(bytes(byte ^ 0x42 for byte in payload).decode())
```

## 09 - Buried Session

Difficulty: Hard

Public challenge name: Buried Session

Original local folder: `09_hard_entropy_sandwich`

File: `artifact.bin`

Flag:

```text
0xV01D{XOR_ZLIB_LAYER_CAKE}
```

Solution:

1. The useful stream is inside random-looking bytes.
2. Brute-force offsets and one-byte XOR keys.
3. Look for a valid zlib header after XOR.
4. Decompress the recovered zlib stream.

Python:

```python
from pathlib import Path
import re
import zlib

data = Path("artifact.bin").read_bytes()

for offset in range(len(data)):
    for key in range(256):
        head = bytes(byte ^ key for byte in data[offset:offset + 2])
        if head not in (b"\x78\x01", b"\x78\x9c", b"\x78\xda"):
            continue

        try:
            decoded = zlib.decompress(bytes(byte ^ key for byte in data[offset:]))
        except zlib.error:
            continue

        match = re.search(rb"0xV01D\{[^}]+\}", decoded)
        if match:
            print(match.group(0).decode())
            raise SystemExit
```

## 10 - Black Vault

Difficulty: Impossible

Public challenge name: Black Vault

Original local folder: `10_impossible_missing_pad`

Files:

- `vault.bin`
- `commitment.json`

Organizer-only flag:

```text
0xV01D{IMPOSSIBLE_WITHOUT_THE_PAD_7Q4N9X2R}
```

Explanation:

`vault.bin` is the real flag XORed with a one-time pad. The pad is intentionally not included in participant files. Because a proper one-time pad has no recoverable structure without the pad, the player cannot derive the flag from the public data.

`commitment.json` only contains a SHA-256 commitment for organizer verification. A SHA-256 hash does not allow practical recovery of the original flag.

This challenge is impossible by design.
