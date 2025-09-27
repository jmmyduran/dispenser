#!/bin/bash


cd /home/jimmy

opened_angle=60

f=`ps -fea | grep pigpiod | grep -v grep`

if [ ! "$f" ] ; then
  echo "Starting pigpiod"
  /usr/bin/pigpiod
fi


./open-l.py $opened_angle

if [ "$1" = "nr" ] ; then
  echo -n "Press ENTER to return ..."
  read null
fi

./open-l.py 180

exit 0
