---
paths:
  - 'database/factories/**'
---

# Factories

## fake()->unique() shares one pool across the whole test process
The unique pool is shared by every factory in the PHPUnit process. A field like `fake()->unique()->randomElement([...6 items...])` eventually throws "Maximum retries of 10000 reached", often in an unrelated test. Give unique fields a practically unlimited space (random word plus number), never a short fixed list.

## Relationship defaults multiply rows
A factory that defaults a foreign key to `Other::factory()` creates a row each time; provide states or pass explicit models in tests that create many records.
