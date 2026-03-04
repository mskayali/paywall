---
description: Convert a PHP project (typically a Yii2 component/module) into a standalone Packagist-ready Composer package with tests, examples, and publish to GitHub + Packagist
---

# Packagist Package Conversion & Publication Workflow

This workflow converts an existing PHP project (typically embedded in a Yii2 application) into a standalone, PSR-4 compliant Composer package and publishes it to GitHub and Packagist.

## Reference Implementation

The `mskayali/halkode` project was the first package converted using this workflow:
- **GitHub:** https://github.com/mskayali/halkode
- **Packagist:** https://packagist.org/packages/mskayali/halkode
- **Pattern:** Payment gateway SDK with 12 API endpoints, token management, encryption

---

## Phase 1: Audit & Plan

### 1.1 Scan for Framework Dependencies
Search all PHP files for Yii-specific calls that must be removed or abstracted:

```bash
grep -rn 'Yii::\$app->' src/ --include='*.php'
grep -rn 'Yii::t(' src/ --include='*.php'
grep -rn 'use Yii;' src/ --include='*.php'
```

Common dependencies to eliminate:
| Dependency | Replacement |
| --- | --- |
| `Yii::$app->redis` | `TokenStorageInterface` + `MemoryTokenStorage` (default) |
| `Yii::$app->getSecurity()` | Native `openssl_encrypt` / `openssl_decrypt` |
| `Yii::$app->params['key']` | Constructor config properties with setters |
| `Yii::$app->language` | `$language` property on Client, passed to methods |
| `Yii::t('app', ...)` | `strtr()` with parameter placeholders |

### 1.2 Scan for Namespace Issues
```bash
grep -rn '^namespace ' src/ --include='*.php' | sort
```
All namespaces must follow the pattern: `vendorname\packagename\...`

### 1.3 Check for Turkish/Non-English Comments
```bash
grep -rn '[çşğüöıİÇŞĞÜÖ]' src/ tests/ examples/ --include='*.php'
```

### 1.4 Create Implementation Plan
- Document all Yii dependencies found and their replacements
- List namespace changes needed
- Identify models, services, and interfaces to create
- Get user approval before proceeding

---

## Phase 2: Refactor Source Code

### 2.1 Create Package Structure
```
project-root/
├── composer.json
├── phpunit.xml
├── .gitignore
├── README.md
├── src/
│   ├── Client.php           # Main client class (extends yii\base\Component)
│   ├── TokenStorageInterface.php
│   ├── MemoryTokenStorage.php
│   ├── models/              # Request/Response/Body models
│   └── services/            # Service classes with API methods
├── tests/
│   ├── bootstrap.php
│   └── *Test.php
└── examples/
    └── *.php
```

### 2.2 Create composer.json
```json
{
    "name": "vendorname/packagename",
    "description": "Package description",
    "type": "yii2-extension",
    "keywords": ["yii2", "relevant", "keywords"],
    "license": "MIT",
    "homepage": "https://github.com/vendor/repo",
    "minimum-stability": "stable",
    "authors": [{"name": "Author Name", "email": "email@example.com"}],
    "repositories": [
        {"type": "composer", "url": "https://asset-packagist.org"}
    ],
    "require": {
        "php": ">=8.1",
        "yiisoft/yii2": "~2.0.0",
        "yiisoft/yii2-httpclient": "~2.0.0"
    },
    "require-dev": {
        "phpunit/phpunit": "^10.0"
    },
    "autoload": {
        "psr-4": {"vendorname\\packagename\\": "src/"}
    },
    "autoload-dev": {
        "psr-4": {"vendorname\\packagename\\tests\\": "tests/"}
    },
    "extra": {"bootstrap": []},
    "config": {"allow-plugins": {"yiisoft/yii2-composer": true}}
}
```

### 2.3 Create .gitignore
```
/vendor/
composer.lock
.DS_Store
.idea/
.phpunit.cache/
*.swp
*.swo
```

### 2.4 Refactor Client.php
- Remove `Yii::$app->redis` → use `TokenStorageInterface`
- Remove `Yii::$app->getSecurity()` → use `openssl_encrypt/decrypt`
- Remove `Yii::$app->params` → use constructor config properties
- Add `BASE_URL_DEV` and `BASE_URL_PROD` constants
- Keep `extends Component` for Yii2 compatibility

### 2.5 Refactor Services
- Remove `Yii::t()` → use `strtr()` with placeholders
- Pass `$language` from Client to `BaseResponse::toResponse()`
- Watch for **operator precedence bugs** in ternary expressions

### 2.6 Update All Namespaces
```bash
# Find all files and update namespaces
find src/ -name '*.php' -exec grep -l 'namespace old\\namespace' {} \;
```

### 2.7 Translate All Comments to English
```bash
# Find remaining non-English text
grep -rn '[çşğüöıİÇŞĞÜÖ]' src/ tests/ examples/ --include='*.php'
```

### 2.8 Install Dependencies
// turbo
```bash
composer install
```

---

## Phase 3: Testing

### 3.1 Create PHPUnit Config (phpunit.xml)
```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="vendor/phpunit/phpunit/phpunit.xsd"
         bootstrap="tests/bootstrap.php"
         executionOrder="depends,defects"
         colors="true">
    <testsuites>
        <testsuite name="Default">
            <directory>tests</directory>
        </testsuite>
    </testsuites>
    <source><include><directory>src</directory></include></source>
</phpunit>
```

### 3.2 Create Test Bootstrap (tests/bootstrap.php)
```php
<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

new \yii\console\Application([
    'id' => 'test-app',
    'basePath' => __DIR__,
]);
```

### 3.3 Write Test Suites
Create these test files in order:
1. **AutoloadTest.php** — Verify every class loads via PSR-4 (data provider pattern)
2. **MemoryTokenStorageTest.php** — Interface, CRUD, TTL, overwrites
3. **ClientTest.php** — Constants, config, hash, encryption, token round-trip, auth headers
4. **BaseResponseTest.php** — Success/failure, language support, status codes
5. **ModelTest.php** — Validation rules, toApiArray for all request/body models
6. **PaymentServicesTest.php** — All endpoint methods return proper responses

### 3.4 Key Testing Patterns

**DynamicModel property access:** Yii2's `DynamicModel` uses `__get()` magic, so `assertObjectHasProperty` won't work. Use `$result->attributes()` or direct attribute access instead.

**Endpoints without required fields:** Some endpoints pass validation with empty models (no required fields). Test these with `assertHasSuccessAttribute()` instead of `assertFalse($result->success)`.

**Duplicate enum declarations:** If multiple models declare the same enum inline, extract it to a shared file.

### 3.5 Run Tests
// turbo
```bash
./vendor/bin/phpunit --testdox
```

---

## Phase 4: Examples

### 4.1 Create Example Files
For each service endpoint, create a working example in `examples/`:
- **all_services.php** — Every endpoint with realistic data
- **redis_token_storage.php** — Custom `TokenStorageInterface` with Redis + encrypted variant
- **yii2_integration.php** — Component config + controller patterns

### 4.2 Example Bootstrap Pattern
```php
<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

new \yii\console\Application([
    'id' => 'example-app',
    'basePath' => __DIR__,
]);
```

---

## Phase 5: README

### 5.1 English-Only README with These Sections:
1. **Header** — Package name, description, official docs link
2. **Requirements** — PHP version, Yii2 dependencies
3. **Installation** — `composer require vendor/package`
4. **Configuration** — Yii2 component config + standalone usage + environment URLs table
5. **Quick Start** — Complete working example
6. **API Reference** — Table of all service methods with endpoints and descriptions
7. **Payment Workflows** — Step-by-step scenarios with code:
   - Hosted payment page (purchase link)
   - Direct card payment (2D)
   - 3D Secure payment
   - Pre-authorization + capture
   - Full/partial refund
   - Transaction monitoring & reconciliation
   - Installment query before payment
   - POS selection
8. **Token Storage** — Default (memory), plain Redis, encrypted Redis (AES-256-CBC)
9. **Error Handling** — Response structure, status code table
10. **Testing** — How to run tests, coverage table
11. **Project Structure** — Directory tree
12. **License**

### 5.2 Include Official Integration Docs Reference
```markdown
> **📖 Official Integration Docs:** This SDK is built based on the official
> [Integration Documentation](https://github.com/OriginalOrg/Docs).
```

---

## Phase 6: Final Review

### 6.1 Checklist
- [ ] No Turkish/non-English comments in `src/`, `tests/`, `examples/`
- [ ] No Yii framework dependencies (`Yii::$app->*`, `Yii::t()`)
- [ ] All namespaces follow PSR-4: `vendorname\packagename\...`
- [ ] No operator precedence bugs (especially ternary expressions)
- [ ] No duplicate class/enum declarations across files
- [ ] All typed properties have default values (prevent "accessed before initialization")
- [ ] `.gitignore` includes: `/vendor/`, `composer.lock`, `.phpunit.cache/`, `.DS_Store`
- [ ] `composer.json` has: `minimum-stability`, `homepage`, relevant `keywords`
- [ ] All tests pass: `./vendor/bin/phpunit --testdox`

---

## Phase 7: Publish

### 7.1 Initialize Git & Push to GitHub
```bash
cd project-root/
git init
git add .
git commit -m "Initial release: Package description

- Feature summary
- N tests, M assertions"
git remote add origin https://github.com/vendor/repo.git
git branch -M main
git push -u origin main
```

### 7.2 Create Version Tag
```bash
git tag -a v1.0.0 -m "v1.0.0 - Initial release"
git push origin v1.0.0
```

### 7.3 Submit to Packagist
1. Go to https://packagist.org/packages/submit
2. Enter repository URL: `https://github.com/vendor/repo`
3. Click "Check" then "Submit"

### 7.4 Configure Auto-Update Webhook (Optional)
1. Go to GitHub repo → Settings → Webhooks
2. Add webhook URL: `https://packagist.org/api/github?username=YOURUSERNAME`
3. Content type: `application/json`
4. Secret: your Packagist API token

### 7.5 Future Releases
```bash
git tag -a v1.1.0 -m "v1.1.0 - description"
git push origin v1.1.0
```
Packagist will auto-detect the new tag if webhook is configured.

---

## Common Pitfalls & Solutions

| Issue | Solution |
| --- | --- |
| `DynamicModel` has no `success` property | Use `$model->attributes()` array check, not `assertObjectHasProperty` |
| Duplicate enum in multiple files | Extract to shared file, use `use` import |
| Ternary precedence: `'str' . $a ? B : C` | Add parentheses: `'str' . ($a ? B : C)` |
| `TransactionType` accessed before init | Set `?TransactionType $prop = null` |
| `Yii::$app->redis` dependency | Create `TokenStorageInterface` + `MemoryTokenStorage` |
| asset-packagist errors during install | Add `repositories` section in `composer.json` |
| `require_once` lint warnings in examples | Acceptable for example scripts — not autoloaded |
