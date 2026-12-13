# Recaptcha

The `recaptcha` form field type of this bundle (based on `excelwebzone/recaptcha-bundle`) is **deprecated**, because the
[EWZRecaptchaBundle](https://github.com/excelwebzone/EWZRecaptchaBundle) is archived and no longer maintained.
Instead install a Recaptcha bundle of your choice in your project and add its form type
to the `DynamicFormType` with a Symfony form type extension.

Bundles supporting Symfony 7 and 8:

- [karser/karser-recaptcha3-bundle](https://github.com/karser/KarserRecaptcha3Bundle) (reCAPTCHA v3)
- [beelab/recaptcha2-bundle](https://github.com/Bee-Lab/BeelabRecaptcha2Bundle) (reCAPTCHA v2)
- [victor-prdh/recaptcha-bundle](https://github.com/victor-prdh/recaptcha-bundle)
- [gjuric/recaptcha-bundle](https://github.com/gjuric/EWZRecaptchaBundle) (requires PHP 8.4)

The following example uses [karser/karser-recaptcha3-bundle](https://github.com/karser/KarserRecaptcha3Bundle).
Other bundles work the same way, only the type and constraint classes differ.

## Installation

```bash
composer require karser/karser-recaptcha3-bundle
```

Register the bundle in `config/bundles.php` and configure the keys as described in the
[bundle documentation](https://github.com/karser/KarserRecaptcha3Bundle#installation).

## Form type extension

Create the extension in your project:

```php
<?php

declare(strict_types=1);

namespace App\Form\Extension;

use Karser\Recaptcha3Bundle\Form\Recaptcha3Type;
use Karser\Recaptcha3Bundle\Validator\Constraints\Recaptcha3;
use Sulu\Bundle\FormBundle\Form\Type\DynamicFormType;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\FormBuilderInterface;

final class DynamicFormTypeExtension extends AbstractTypeExtension
{
    public static function getExtendedTypes(): iterable
    {
        return [DynamicFormType::class];
    }

    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder->add('recaptcha', Recaptcha3Type::class, [
            'action_name' => 'sulu_form',
            'constraints' => [
                new Recaptcha3(),
            ],
        ]);
    }
}
```

It is recommended to add the field with `'mapped' => false`, so its value is not saved with the form data,
and in most cases with `'label' => false`.
The `Recaptcha3Type` of karser sets `'mapped' => false` by default, other types may not, so set it for them.

With autoconfiguration the extension is registered automatically. Otherwise tag the service with `form.type_extension`.

The field is added to every dynamic form. The form field type `recaptcha` of the admin is not needed then.
