# V5.0 Regeneration Guide

This document outlines how to regenerate the Luscii/php-fhir-model library using the latest dcarbone/php-fhir generator for a v5.0 major release.

## Why v5.0?

The v5.0 release would:
- **Fix PHP 8.1 deprecation warnings** properly with `: mixed` return types
- **Modernize the codebase** with PHP 8.1+ features (typed properties, attributes, etc.)
- **Improve code quality** with latest generator improvements
- **Require PHP 8.1+** (breaking change, hence major version bump)

## Comparison: v4.0.1 (Manual Fix) vs v5.0 (Regeneration)

### v4.0.1 Approach (PR #13 - Already Submitted)
- **Change**: Add `#[\ReturnTypeWillChange]` attribute to 650+ files
- **Lines changed**: ~1,300 (2 per file)
- **Breaking changes**: None
- **PHP requirement**: Unchanged (^7.1 | ^8.0)
- **Risk**: Minimal
- **Benefit**: Solves PHP 8.1 warnings immediately

### v5.0 Approach (This Guide)
- **Change**: Complete regeneration from latest generator
- **Lines changed**: Potentially millions
- **Breaking changes**: Yes (namespace structure, class architecture)
- **PHP requirement**: ^8.1
- **Risk**: High (requires extensive testing)
- **Benefit**: Modern PHP 8.1+ codebase with proper types

## Key Differences in Generated Code

| Aspect | v4.0.0 (Old Generator) | v5.0 (New Generator) |
|--------|----------------------|---------------------|
| **jsonSerialize** | `public function jsonSerialize()` | `public function jsonSerialize(): mixed` |
| **Namespace** | `HL7\FHIR\R4` | `HL7\FHIR\Versions\R4\Types` |
| **Property types** | DocBlock only | Typed properties with PHP 8 attributes |
| **Constants** | `const FIELD_NAME` | `public const FIELD_NAME` |
| **Validation** | Basic | Advanced with `TypeValidationsTrait` |
| **Attributes** | None | `#[FHIRExtension]`, etc. |

## Regeneration Steps

### Prerequisites
- PHP 8.1 or newer
- Composer
- Git

### Step 1: Clone the Generator
```bash
cd ~/Code
git clone https://github.com/dcarbone/php-fhir.git
cd php-fhir
composer install --no-dev
```

### Step 2: Download FHIR R4 Spec
```bash
cd input
mkdir -p R4
cd R4
curl -L -o fhir-codegen-xsd.zip https://hl7.org/fhir/R4/fhir-codegen-xsd.zip
unzip -q fhir-codegen-xsd.zip
rm fhir-codegen-xsd.zip
cd ../..
```

### Step 3: Create Luscii-Compatible Config

**Option A: Keep Current Namespace (`HL7\FHIR\R4`)**

Create `bin/config-luscii.php`:
```php
<?php declare(strict_types=1);

return [
    'libraryPath' => __DIR__ . '/../output-luscii/src',
    'libraryNamespacePrefix' => '\\HL7\\FHIR',
    'librarySchemaLibxmlOpts' => LIBXML_NONET | LIBXML_BIGLINES | LIBXML_PARSEHUGE,
    'testsPath' => __DIR__ . '/../output-luscii/tests',
    'testsNamespacePrefix' => '\\FHIR\\Tests',
    'versions' => [
        ['name' => 'R4', 'schemaPath' => __DIR__ . '/../input/R4'],
    ],
];
```

**Note**: Latest generator uses `HL7\FHIR\Versions\R4\Types` structure. You'll need to either:
1. Accept the new namespace (breaking change)
2. Modify the generator to use old structure
3. Post-process generated files to match old namespace

**Option B: Accept New Namespace Structure**

Use the default generator config with `DCarbone\PHPFHIRGenerated` namespace, then update Luscii's composer.json autoload to match.

### Step 4: Generate Classes
```bash
mkdir -p output-luscii/src output-luscii/tests
php bin/generate.php --config bin/config-luscii.php
```

Generation will take 1-2 minutes.

### Step 5: Copy to Luscii Repo
```bash
cd ~/Code/php-fhir-model
git checkout -b v5.0-regenerated

# Backup existing src
git mv src src-v4-backup

# Copy generated code
cp -R ~/Code/php-fhir/output-luscii/src .

# Review namespace structure
find src -name "*.php" | head -5 | xargs head -n 10
```

### Step 6: Update composer.json
```json
{
    "name": "luscii/php-fhir-model",
    "require": {
        "php": "^8.1"
    },
    "autoload": {
        "psr-4": {
            "HL7\\FHIR\\": "src/HL7/FHIR"
        }
    }
}
```

**Note**: Adjust autoload namespace based on what the generator produced.

### Step 7: Test Generated Code
```bash
composer install
composer dump-autoload

# Run existing tests (many will likely fail due to namespace changes)
vendor/bin/phpunit
```

### Step 8: Create Migration Guide

Create `MIGRATING_TO_V5.md` documenting:
- Namespace changes
- Class structure changes
- Breaking API changes
- Example migration code

### Step 9: Commit and Push
```bash
git add .
git commit -m "Regenerate with latest dcarbone/php-fhir for v5.0

- Complete regeneration from dcarbone/php-fhir latest (October 2025)
- PHP 8.1+ requirement
- Proper return types (jsonSerialize(): mixed)
- Modern PHP 8.1 features (typed properties, attributes)
- Updated namespace structure

BREAKING CHANGES:
- Minimum PHP version: 8.1
- Namespace structure changed
- Class architecture modernized

Fixes PHP 8.1 deprecation warnings properly with return types instead
of #[\ReturnTypeWillChange] attribute.

Generated with:
  dcarbone/php-fhir latest
  FHIR R4 spec from https://hl7.org/fhir/R4/
"

git push origin v5.0-regenerated
```

## Decision: v4.0.1 vs v5.0

### Recommended Approach

**Short term (Immediate):**
- Merge PR #13 (manual `#[\ReturnTypeWillChange]` fix)
- Release as v4.0.1
- ✅ Solves PHP 8.1 warnings now
- ✅ Zero risk of breaking changes
- ✅ Users can upgrade immediately

**Long term (Future):**
- Regenerate with latest generator
- Release as v5.0.0
- ✅ Modern PHP 8.1+ codebase
- ✅ Proper return types
- ⚠️ Requires migration effort from users

### Why Not Regenerate Now?

1. **Namespace structure changed** - Generator now uses `Versions\R4\Types` subdirectory
2. **Requires breaking changes** - Not just jsonSerialize, entire architecture is different
3. **Need extensive testing** - Every consuming application must be tested
4. **Migration guide required** - Users need clear upgrade path
5. **Time investment** - Proper v5.0 release needs weeks of preparation

## Summary

- **PR #13 (v4.0.1)**: Quick fix, safe, backward compatible
- **V5.0 regeneration**: Proper solution, requires major version bump and migration effort

Both approaches are valid. v4.0.1 gives users immediate relief, v5.0 provides long-term modernization.

---

**Generated**: October 10, 2025
**For**: Luscii/php-fhir-model maintainers
**By**: Hammer (Carefeed fork analysis)
