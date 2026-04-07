#!/bin/sh
set -e

if [ -n "$GITHUB_TOKEN" ]; then
    composer config --global github-oauth.github.com $GITHUB_TOKEN
fi

exec "$@"