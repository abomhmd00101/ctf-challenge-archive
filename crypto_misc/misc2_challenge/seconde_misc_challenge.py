import random
import hashlib

number = random.randint(1,10000)
number_str = str(number).encode()
md5_hash = hashlib.md5(number_str).hexdigest()
sha256_hash = hashlib.sha256(number_str).hexdigest()



hashes = [
        ("MD5", md5_hash),
        ("MD5", md5_hash),
        ("SHA-256", sha256_hash),
        ("SHA-256", sha256_hash)
    ]

# 5. ترتيب الهاشات عشوائياً
random.shuffle(hashes)

# 6. استخراج القيم والأنواع بعد الترتيب العشوائي
final_output = "".join([item[1] for item in hashes])


# هون بدنا نعبي اللي راح يبين في الدسكربتشن للتيم
with open("challenge.txt" , "w") as challenge_file:
    chal_desciption = ""
    for hash in final_output:
        chal_desciption += hash
    x = "flag format is : 0xVO1D{firsttype_secondetype_thiredtype_fourthtype}"
    challenge_file.write(f"{chal_desciption} \n\n {x}")






order_labels = [item[0] for item in hashes]

#هون راح نربط اللي ظهر للتيم بالفلاق النهائي
with open("flag_is.txt" , "w") as flag_file:
    flag = ""
    for z in order_labels:
        flag = flag + (z + "_")
    final_flag = f"0xV01D{{{flag}}}"
    flag_file.write(final_flag)