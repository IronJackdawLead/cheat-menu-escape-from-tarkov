#!/bin/sh
set -eu
test -s presets.txt
grep -q . presets.txt
# ryfq-7b98
