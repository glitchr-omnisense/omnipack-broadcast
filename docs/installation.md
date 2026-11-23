---
title: Installation
order: 10
---

# Installation

omnipack/video is installed first (its [installation](https://github.com/glitchr-omnisense/omnipack-video/blob/main/docs/installation.md)).

```bash
composer require omnipack/broadcast
```

```php
// config/bundles.php
Omnisong\Bridge\Symfony\OmnisongBundle::class => ['all' => true],   // omnipack/music's dependency
Base\Music\MusicBundle::class => ['all' => true],
Base\Broadcast\BroadcastBundle::class => ['all' => true],
```

```yaml
# config/routes.yaml
broadcast_controller:
    resource: "@BroadcastBundle/src/Controller/Client"
    type: attribute
    prefix: /
```

```yaml
# config/packages/broadcast.yaml
broadcast:
    programme: live-session   # the site's programme (its slug); null: the first one
    anniversary: 30       # "thirty years ago this week" looks that many years back
```

```twig
{# the layout, after omnipack/video's stylesheet #}
<link rel="stylesheet" href="{{ asset('bundles/broadcast/css/broadcast.css') }}">
```

Then a migration: `broadcast_programme`, `broadcast_episode`,
`broadcast_performance`, `broadcast_performance_performer`, `broadcast_song`,
`broadcast_profile` (and omnipack/music's tables).

A show's site usually closes omnipack/video's uploads and plays its films
where they are:

```yaml
# config/packages/video.yaml
video:
    upload: { enabled: false }
    remote: { hosts: [the-show.example] }
    suggest: { per_channel: 0 }      # one channel for the whole show
```

## Requirements

- PHP 8.2 or later;
- omnisense/omnibase 7.2 or later 7.x, omnibridge/symfony 3.2 or later, omnipack/admin 2.x;
- omnipack/video and omnipack/music 3.1 or later (and omnisong, omnipack/music's
  dependency);
- Symfony 7 or 8 (config, dependency-injection, http-kernel, twig-bundle).

## The persistence

Since 2.2 the bundle requires no Doctrine package: the persistence is the site's choice. With
`omnibridge/doctrine` (the site requires `doctrine/orm` and `doctrine/doctrine-bundle` itself), the tables come
from a migration; with `omnibridge/eloquent`, from the entities' description - `bin/console omnibridge:schema:create`
on an empty database, `bin/console omnibridge:schema:update --force` after an upgrade. The entities (`src/Entity`) are
found by themselves on either.

## Filling it

The bundle has no importer: a site writes the one its source needs (the show
the bundle was written for reads its channel's films and their sections),
with `TitleParser` to read each title and `Catalogue` to find or make its
artists and song ([Reading titles](titles.md)). The titles it cannot read are
kept, marked not recognised, for the back office to complete.
