# E-Commerce Flutter App — UI Reference Build

This project is a Flutter implementation of the supplied `ecommerce_mobile.zip` UI references, wired to the Laravel API from `Untitled.zip`.

## 1. Create the Flutter project from scratch

If you want to reproduce the setup yourself:

```bash
flutter create ecommerce_mobile
cd ecommerce_mobile
```

Then copy this project's `lib/` directory and `pubspec.yaml` into the new project, or use this starter directly.

Install packages:

```bash
flutter pub get
```

## 2. Run the Laravel API

From the Laravel project:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

The API is documented as:

```text
http://localhost:8000/api/v1
```

## 3. Configure the API URL

The Flutter app reads `API_BASE_URL` using `--dart-define`.

### Android Emulator

```bash
flutter run --dart-define=API_BASE_URL=http://10.0.2.2:8000/api/v1
```

### iOS Simulator / Flutter desktop / Web

```bash
flutter run --dart-define=API_BASE_URL=http://127.0.0.1:8000/api/v1
```

### Physical Android/iPhone

Use the computer's LAN IP, for example:

```bash
flutter run --dart-define=API_BASE_URL=http://192.168.1.20:8000/api/v1
```

Make sure the phone and computer are on the same network and the Laravel server is reachable from the phone.

## 4. Demo customer login

The Laravel seed data includes:

- Email: `rithy.sok@example.com`
- Password: `password`

## 5. UI flow implemented

The reference screens are represented by:

- Splash
- Login / Register
- Home
- Categories
- Product listing
- Product detail
- Cart
- Checkout
- My Orders
- Wishlist
- Profile
- Search
- Reviews

The main navigation and orange visual language follow the supplied screenshots: white surfaces, rounded cards, orange CTA buttons, compact bottom navigation, Plus Jakarta Sans, and light gray borders/backgrounds.

## 6. Project structure

```text
lib/
  core/
    constants/
    theme/
    widgets/
  models/
  providers/
  screens/
    auth/
    cart/
    categories/
    checkout/
    home/
    orders/
    products/
    profile/
    reviews/
    search/
    splash/
    wishlist/
  services/
  widgets/
  main.dart
```

## 7. API integration

`lib/services/api_service.dart` contains the HTTP client for:

- authentication
- settings / banners
- categories
- products / search
- cart
- wishlist
- addresses
- orders
- reviews

`AuthProvider` persists the Sanctum token with `shared_preferences`, while `CartProvider` keeps cart state and synchronizes with the backend when authenticated.

## 8. Reference screenshots

The original supplied screenshots are included under:

```text
design_reference/
```

They are there as visual targets while adjusting spacing, typography, colors, and component sizes.

## Important

I could not run `flutter analyze` or `flutter run` in this environment because the Flutter SDK is not installed here. The starter is based on the Flutter project already included in the supplied backend archive and has been renamed/configured as `ecommerce_mobile`.

Recommended first commands on your machine:

```bash
flutter pub get
flutter analyze
flutter run --dart-define=API_BASE_URL=http://10.0.2.2:8000/api/v1
```
