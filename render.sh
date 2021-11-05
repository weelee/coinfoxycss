#!/bin/bash

#php dump.php | while read line;
#do
#  IFS='|' read -ra array <<< "$line"
#  php -f index.php prod=${array[1]} > ${array[0]}.html
#done

ls *.php | while read line;
do
  echo $line;
  IFS='.' read -ra array <<< "$line"
  php $line > ${array[0]}.html
done

mv *.html ./dump/.
cp -R css js img ./dump
