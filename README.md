# ntfyKit | PluralKit Fronters ntfy Pusher

## How to use
- Create a ntfy subscription
  - Go to https://ntfy.sh/app
  - Create a free account (optional)
  - Click "Subscribe to a topic" and give it a name (make it super super unique so nobody guesses it or duplicates it on accident!)
  - Copy its URL - that should look something like this: `https://ntfy.sh/Qu4zMvKbZdy8DXMs`
  - *If you have your own ntfy server, you can put that in instead and it'll work fine too, so long as token authentication isn't necessary.*
- Fill out the form at https://ntfykit.neartsua.me/
- Share the ntfy URL with anyone who wants to get notifications! (Will work in browsers, on phones with the ntfy iOS or Android app, or as a PWA, etc.)

To remove, put in your PluralKit ID and your PluralKit token and click "Remove." (This is permanent and you will need to re-submit if you want another one.) 

## More info
Originally this was actually an RSS feed generator, but that isn't really rapid enough to be useful, so I rewrote it to use ntfy instead!

Once a PluralKit system is authenticated and registered, a JS script that runs every minute or so pulls the current PluralKit fronter ID and compares it to the previous fronter ID. If they're different, it pushes the fronter's display name to the ntfy URL.

Data stored: 5- or 6-letter PluralKit system ID, 5- or 6-letter ID of the last fronter, and ntfy URL. That's all, and this pusher does not obtain any data that is not public already (so you'll need to have at least "current fronters" public in PluralKit's settings).

PluralKit tokens are NOT stored and are only used to authenticate with PluralKit itself a single time when registering, so that people cannot create a notification stream for other people without them knowing.