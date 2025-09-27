#!/bin/bash
action=$1
event_payload="$2"
rule_payload="$3"
sudo /var/www/html/action/process_action.sh $action "$event_payload" "$rule_payload"
exit 0
