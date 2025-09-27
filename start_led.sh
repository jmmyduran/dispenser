#!/bin/bash

mode=$1

pid=`ps -fea | grep "led.py $mode" | grep -v grep | awk '{print $2}'`

if [ ! "$pid" ] ; then
  /home/jimmy/stop_led.sh
  nohup /home/jimmy/led.py $mode >/dev/null 2>&1 &
else
  echo "LED already runnning" 
fi
exit 0
