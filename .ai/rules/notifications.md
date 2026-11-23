---
paths:
  - 'app/Notifications/**'
  - 'app/Support/NotificationCatalog.php'
  - 'app/Jobs/SendWebPushNotification.php'
---

# Notifications

* New notification types extend `App\Notifications\AppNotification`.
* Register every type in `App\Support\NotificationCatalog` so it shows in users' notification preferences; channels delivered are the intersection of the type's channels and the user's preferences.
* Web push is delivered by `SendWebPushNotification` through `defer` (see `.ai/rules/app.md`).
* Text comes from `lang/*/notifications.php`, in the recipient's locale.
* Check delivery with `notifications:test {email} --sync` and `notifications:diagnose`.
