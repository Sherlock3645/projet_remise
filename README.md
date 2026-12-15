# Projet Remise

Projet PHP permettant de calculer une remise de 10 %.

## Structure

- `public/` : formulaire HTML et PHP
- `src/` : classes PHP
- `test/` : tests unitaires PHPUnit
- `.github/workflows/` : automatisation des tests

## Installation

```bash
composer install
```

## Lancer le projet

```bash
php -S localhost:8000 -t public
```

Ouvrir http://localhost:8000.

## Lancer les tests

```bash
vendor/bin/phpunit
```

## Fonctionnement

La classe `Remise` possède :

- Une propriété `float remise`.
- Une méthode `calcul(float)` qui retourne 10 % du montant.
