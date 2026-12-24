# savepearlharbor.com

WordPress mirror of Habr articles. Read `README.md` first: it maps every file here
to its place on the server.

- The texts are copies of Habr posts. Do not rewrite them or tune them for search;
  only technical and security changes. Deleting posts is the owner's decision.
- `server/bin/`, compose, nginx, php, cron: edit in the ansible role `compose-sites`,
  then copy here.
- `server/mu-plugins/`, `server/robots.txt`: edit here, then copy to the server.
- Permalinks are plain (`/?p=N`). Changing them makes nginx answer 410 everywhere.
- The repository is public: no secrets, WordPress logins, personal data or
  traffic numbers. Server paths and the unix user `deploy` are not secret.
- Changes go to `CHANGELOG.md`.
