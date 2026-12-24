#!/bin/bash
# Page cache settings for the live site. Run inside public_html after installing LiteSpeed Cache.
# Full pages only: no CSS/JS changes, no image service, no outside account.
set -e
o() { wp litespeed-option set "$1" "$2" >/dev/null && echo "$1 = $(wp litespeed-option get "$1" | tr '\n' ' ')"; }
o cache 1
o cache-priv 0
o cache-commenter 0
o cache-rest 0
o cache-mobile 0
o cache-ttl_pub 172800      # 2 days; a new day clears everything anyway
o cache-ttl_frontpage 172800
o cache-ttl_feed 172800
o purge-upgrade 1
o purge-stale 1             # keep serving the old copy while a new one is built
o purge-post_all 1          # hubs, homepage and "keep reading" lists all change with a post
o cache-exc $'/go/\n/visit/'
o cache-exc_qs 'su_msg'
o cache-drop_qs $'fbclid\ngclid\nutm*\n_ga\nmsclkid\nmc_cid\nmc_eid\nck_subscriber_id'
for off in optm-css_min optm-js_min optm-html_min media-lazy esi object guest; do o $off 0; done
