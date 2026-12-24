#!/bin/bash
# Open every sitemap page once, one at a time, so visitors get kept copies. ~40 s, never more than a few pages a second.
B=https://shepherduniverse.com
{ echo "$B/"; curl -s $B/sitemap_index.xml | grep -oE "$B/[a-z0-9_-]+-sitemap[0-9]*\.xml" | while read -r m; do curl -s "$m" | grep -oE "<loc>$B/[^<]*" | cut -c6- | grep -v wp-content; done; } | sort -u | while read -r u; do
	curl -s -o /dev/null -w "%{http_code} " "$u"; sleep 0.1
done | tr ' ' '\n' | sort | uniq -c
