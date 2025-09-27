#!/usr/bin/python

import RPi.GPIO as GPIO
import time
import sys


if len(sys.argv) != 2:
    print("No arguments passed, LED mode required.")
    sys.exit()

led_mode = sys.argv[1]

# Use BCM numbering
GPIO.setmode(GPIO.BCM)

# Define the GPIO pin
GPIO_PIN = 15
GPIO.setup(GPIO_PIN, GPIO.OUT, initial=GPIO.LOW)

# Default OFF
led_state = GPIO.LOW

ok = 0
if ( led_mode == "fast" ) :
  ok=1
  t1 = 0.1
  t2 = 0.1
  
if ( led_mode == "heart-beat" ) :
  print ("LED activate in HEART-BEAT mode.")
  ok=1
  t1 = 1
  t2 = 0.1

if ( led_mode == "on" ) :
  ok=2
  led_state = GPIO.HIGH

if ( led_mode == "off" ) :
  ok=2
  led_state = GPIO.LOW

if ( ok == 0 ) :
  print ("Using default!")
  ok=1
  led_mode = "default"
  t1 = 0.5
  t2 = 3
else :
  print ("ok")



try:
    while True:
      if ( ok == 1 ) :
     
        GPIO.output(GPIO_PIN, GPIO.LOW)
        time.sleep(t1)

        GPIO.output(GPIO_PIN, GPIO.HIGH)
        time.sleep(t2)

      else :
        GPIO.output(GPIO_PIN, led_state)
        time.sleep(1)


except KeyboardInterrupt:
    print("\nInterrupted by user.")

finally:
    GPIO.cleanup()
    print("GPIO cleaned up.")


