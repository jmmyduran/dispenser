#!/usr/bin/python

import pigpio
import time
import sys

SERVO_GPIO = 23  # Use your desired GPIO pin (BCM numbering)

angle =  float(sys.argv[1])

# Setup
pi = pigpio.pi()

if not pi.connected:
    print("Could not connect to pigpio daemon. Is it running?")
    exit()

def angle_to_pulsewidth(angle):
    # Convert angle (0 to 180) to pulse width (500 to 2500 microseconds)
    return int(500 + (angle / 180.0) * 2000)

try:
#      angle = float(input('Enter angle between 0 & 180: '))
      pulsewidth = angle_to_pulsewidth(angle)
      pi.set_servo_pulsewidth(SERVO_GPIO, pulsewidth)
      time.sleep(0.5)
#   angle = 0
#   pulsewidth = angle_to_pulsewidth(angle)
#   pi.set_servo_pulsewidth(SERVO_GPIO, pulsewidth)
#   time.sleep(0.5)


finally:
    # Cleanup
    pi.set_servo_pulsewidth(SERVO_GPIO, 0)
    pi.stop()
#    print("Servo control stopped.")

