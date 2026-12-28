# Lemontrade — Laravel portfolio archive

**This is a deliberately incomplete, redacted historical source snapshot, not a deployable application.** It preserves the original folder layout and reviewed source files from the Laravel MVP; restricted domain logic is omitted at method/field level where possible, with explicit NDA comments and fail-closed stubs. Standard framework files are preserved.

## My role

I developed the initial backend MVP on PHP/Laravel and MariaDB, including the personal account, REST API, external-service integration and background processing with Redis and Laravel Horizon. I continued to maintain the product after launch and contributed to its later React/TypeScript frontend development. This archive is from an earlier snapshot that used Vue experimentally.

The repository includes 142 unchanged reviewed source files from that snapshot (some are standard Laravel/Orchid scaffolding, not claims of individual authorship) and 25 partly redacted files preserving original surrounding code, and 28 entirely omitted implementations or product-specific content. The original commercial rules, referral/binary tree and payout calculations, customer data, credentials, database dumps, operational infrastructure and original Git history are excluded. The historical root is for code review only; it is not runnable or a security-hardened modern application.

## Runnable portfolio demonstration

The separate `demo/` directory is an independently prepared, synthetic Laravel integration and queue example. It illustrates a source contract, deterministic import, scheduling, transactions and replay-safe persistence without customer data or proprietary logic. See `demo/README.md` for installation and test instructions. It does not claim to reproduce the original commercial subsystem.

## Other projects

- [Airinfin](https://airinfin.com/) — a live product I developed independently and continue to maintain.
- [Carbon Registry — public showcase](https://carbonreg.ru/) — I implemented the public-facing showcase while working at IT_ONE. My internal contribution also included a shared DataGrid for 14 registries, Excel export and server-side pagination, filtering and sorting in three large registries.
- [NovaSkill dashboard](https://roman-rachkov.github.io/novaskill-report/) — a separate interactive reporting and automation example.

## Attribution

Historical framework scaffolding and dependency names are included for context; third-party components remain subject to their original licenses. The production source and restricted portions are not licensed or distributed by this archive. No original Git history is included.
