#!/bin/bash

cd /home/jimmy

opened_angle=120

f=`ps -fea | grep pigpiod | grep -v grep`

if [ ! "$f" ] ; then
  echo "Starting pigpiod"
  /usr/bin/pigpiod
fi


./open-r.py $opened_angle
if [ "$1" = "nr" ] ; then
  echo -n "Press ENTER to return ..."
  read null
fi

./open-r.py 0

exit 0
