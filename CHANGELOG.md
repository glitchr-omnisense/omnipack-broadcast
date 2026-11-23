# Changelog

## 2.2.0

Doctrine is the site's choice: the bundle requires no Doctrine package and runs on omnibridge/eloquent as on
omnibridge/doctrine (omnisense/omnibase 7.2, omnibridge/symfony 3.2). Nothing changes in its code.

- `doctrine/orm` and `doctrine/doctrine-bundle` leave `require` (they stay in `require-dev` for the Doctrine half of
  the suite). A site on Doctrine requires them itself, with `omnibridge/doctrine`; one on Eloquent requires
  `omnibridge/eloquent` - both suggested. `doctrine/collections` (the entities' collections, no ORM) is required; `omnisense/omnibase` `^7.2`, `omnibridge/symfony` `^3.2`: the
  entities are discovered (`src/Entity`) on either persistence.
- `omnipack/music` and `omnipack/video` `^3.1` (they required `^2.0`, which their 3.x left behind: the bundle could
  not be installed beside them).
- Tested without Doctrine: `tests/WithoutDoctrineTest` boots the bundle on `Base\Testing\PackageKernel`, Doctrine's
  namespaces absent, makes the schema with `omnibridge:schema:create` and writes and reads a record.

## 2.0.0

omnibase/broadcast is a broadcast's site on omnisense/omnibase: a programme, its episodes, and for each film of an
episode what it is - a song played live (by whom, a cover, a duet), an interview, the whole show, a bonus. It names only
`Base\` classes: its repositories extend `Base\Database\Repository\ServiceEntityRepository` and speak the core's finder
language, its services write through `Base\Contract\UnitOfWork` and read other classes through
`Base\Database\Repository\Repositories`. Each query is written once in the finder language, the songs with several
versions and the duets included (`findValuesBy()` with an aggregate and a `having`), and compiled by the engine of the
persistence chosen (omnibridge/doctrine or omnibridge/eloquent).
