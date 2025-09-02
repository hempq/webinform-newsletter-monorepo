# Newsletter Monorepo (demo)

Ez a váz egy közös PHP REST API köré épített demonstráció, mely tartalmaz:
- [backend-php](http://185-220-204-194.cloud-xip.com/): Vanilla PHP + Twig + jQuery frontend (AJAX) + MySQL 
- [react-app](http://185-220-204-194.cloud-xip.com/react/): React (hooks) single-page app, mock adatkezeléssel, teszt 
- flutter_app: Flutter mobil app (Provider), mock adatkezeléssel, teszt

## Indítás (rövid útmutató)

### PHP/Twig/React:
Előfeltételek:
- Docker
- Docker Compose

bash git clone [https://github.com/hempq/webinform-newsletter-monorepo](https://github.com/hempq/webinform-newsletter-monorepo)

cd webinform-newsletter-monorepo

docker compose up -d --build

### Fluter
flutter pub get

flutter run -d chrome

