#!/bin/bash

action=$1
event_payload="$2"
rule_payload="$3"

echo "`date`:action:$action , event_payload:($event_payload) , rule_payload:($rule_payload)"

BD=/var/www/html/action
scr=$BD/${action}.sh

if [ ! -x $scr ] ; then
  echo "ERROR:invalid action \"$action\" !"
  exit 0
fi

$scr "$event_payload" "$rule_payload"
rc=$?
if [ "$rc" = "0" ] ; then
  echo "`date`:action:$action executed OK."
fi

exit $rc
