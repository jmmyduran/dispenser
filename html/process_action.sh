#!/bin/bash
ACTION="$1"


BDIR=/home/jimmy

case "$ACTION" in
    dispense_right)
        echo "Dispensing right"
        # insert hardware control code here
        /usr/bin/sudo $BDIR/open-r.sh
        ;;
    dispense_left)
        echo "Dispensing left"
        /usr/bin/sudo $BDIR/open-l.sh
        ;;
    play_recording)
        echo "Playing recording"
        /usr/bin/sudo $BDIR/play_recording.sh
        ;;
    capture_video)
        echo "Capturing video"
        ;;
    led_on)
        echo "Turning LED on"
        /usr/bin/sudo $BDIR/start_led.sh on
        ;;
    led_off)
        echo "Turning LED off"
        /usr/bin/sudo $BDIR/start_led.sh off
        ;;
    led_blink1)
        echo "LED blinking pattern 1"
        /usr/bin/sudo $BDIR/start_led.sh fast
        ;;
    led_blink2)
        echo "LED blinking pattern 2"
        /usr/bin/sudo $BDIR/start_led.sh heart-beat
        ;;
    *)
        echo "Unknown action: $ACTION"
        exit 1
        ;;
esac

