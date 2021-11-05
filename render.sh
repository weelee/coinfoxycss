#!/bin/bash

#php dump.php | while read line;
#do
#  IFS='|' read -ra array <<< "$line"
#  php -f index.php prod=${array[1]} > ${array[0]}.html
#done

php index.php > index.html
php login.php > login.html
php signup.php > signup.html
php dashboard.php > dashboard.html
php accountsecurity.php > accountsecurity.html
php trades.php > trades.html
php adverts.php > adverts.html
php buy_01.php > buy_01.html

cp *.html ./dump/.
cp -R css js img ./dump
