#!/usr/bin/python

import RPi.GPIO as GPIO
import time

GPIO.setmode(GPIO.BCM)
GPIO.setup(20, GPIO.OUT)

GPIO.output(20, GPIO.HIGH)  # Turn speaker ON
time.sleep(1)


GPIO.cleanup()

