import hashlib
import random

number = random.randint(1, 10000)
number_bytes = str(number).encode()
md5_hash = hashlib.md5(number_bytes).hexdigest()
sha256_hash = hashlib.sha256(number_bytes).hexdigest()

hashes = [
    ("MD5", md5_hash),
    ("MD5", md5_hash),
    ("SHA-256", sha256_hash),
    ("SHA-256", sha256_hash),
]

# Randomize the order of the four hashes.
random.shuffle(hashes)
final_output = "".join(item[1] for item in hashes)

# Write the participant-facing challenge description.
with open("challenge.txt", "w", encoding="utf-8") as challenge_file:
    flag_format = "flag format is: 0xV01D{firsttype_secondtype_thirdtype_fourthtype}"
    challenge_file.write(f"{final_output}\n\n{flag_format}")

# Preserve the randomized order in the author-only flag file.
order_labels = [item[0] for item in hashes]
with open("flag_is.txt", "w", encoding="utf-8") as flag_file:
    flag = "_".join(order_labels)
    flag_file.write(f"0xV01D{{{flag}}}")
