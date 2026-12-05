# Contributing

Every change starts from an issue. Open one with the template that fits, then a pull request that closes it. The pull
request template lists what to check before opening it.

## Local development

Everything needed to work on the package runs in Docker. Start the containers with:

```bash
docker compose up -d
```

Include the browser used by browser tests with:

```bash
docker compose --profile browser up -d
```

Open a shell in the PHP or Node container with:

```bash
docker compose exec php sh
```

```bash
docker compose exec node sh
```

Install the PHP dependencies with:

```bash
docker compose exec php composer install
```

Once they are installed, the PHP container serves a Testbench app on http://localhost:8000, or on the `APP_PORT` set
in `.env`. Try components by hand in a playground of your own, kept in `workbench/` and set up in a `testbench.yaml`
that takes the place of the committed `testbench.yaml.dist`. Git ignores both, so the playground stays local and never
has to match the tests, which bring the pages they need.

## Checks

Check the code style, refactorings and static analysis with:

```bash
docker compose exec php composer check
```

Run the tests, the tests with coverage, or the browser tests with:

```bash
docker compose exec php composer test
```

```bash
docker compose --profile coverage run --rm coverage composer test:coverage
```

```bash
docker compose exec php composer test:browser
```

Browser tests need the browser container running. Watch them live through noVNC on http://localhost:7900, or on the
`SELENIUM_VNC_PORT` set in `.env`.

Test against Laravel 12 or 13 by switching the installed version:

```bash
docker compose exec php composer update --with "laravel/framework:^12.0"
```

```bash
docker compose exec php composer update --with "laravel/framework:^13.0"
```

Stop the containers with:

```bash
docker compose --profile browser down
```
