# ATM Simulator

The main purpose of this project is to provide an object-oriented implementation that simulates ATM withdrawals. 

It was created with simplicity and reusability in mind, with a focus on modeling the withdrawal logic
and calculating which notes to dispense, so no database or a complete web application is provided.

The provided classes are used by simple command-line application which keeps its state in memory for the duration of each session.

The current implementation supports and dispenses only `$20` and `$50` notes based on a provided calculation strategy, 
deducts successful withdrawals from the available stack, and reports when it can't make the exact amount.

## Initialization

Edit `config/init.json` to set the allowed denominations and starting quantity of each note.

The sample starts with ten notes of each denomination (`$700` - `$50`  * 10 + `$20` * 10 ). 

Each new session reloads that starting stock.



## How to run

If you have Docker installed you can use
```sh
make start
```
or run the docker command directly
```sh
docker compose run --rm app
```

You can also run it locally if you have PHP 8.4 and Composer installed.
Run these from the directory root of your project.

```sh
composer dump-autoload
php bin/atm.php
```

## Use the ATM

Enter a whole-dollar amount to dispense at the prompt. 

e.g `120` dispenses two `$50` note and one `$20` note when both are available or 6 `$20`. 

Type `exit` to end the session.
