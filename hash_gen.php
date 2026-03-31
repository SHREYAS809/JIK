<?php
file_put_contents('hash.txt', password_hash('Admin@123', PASSWORD_BCRYPT));
echo "Hash written to hash.txt\n";
