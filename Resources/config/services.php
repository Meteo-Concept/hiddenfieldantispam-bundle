<?php
namespace Symfony\Component\DependencyInjection\Loader\Configurator;

return static function (ContainerConfigurator $container) {
    $services = $container->services();
    $parameters = $container->parameters();

    $services->defaults()
        ->private()
        ->autowire(false)
        ->autoconfigure(false);

    $services->set(
        'meteo_concept_hidden_field_antispam.form_type_extension',
        \MeteoConcept\HiddenFieldAntispamBundle\Form\Extension\Type\FormTypeHiddenFieldAntispamExtension::class
    )
             ->public()
             ->args([
                 '', // enabled
                 '', // field name
                 service('translator')->nullOnInvalid()
             ])
             ->tag('form.type_extension');

    $services->alias(
        \MeteoConcept\HiddenFieldAntispamBundle\Form\Extension\Type\FormTypeHiddenFieldAntispamExtension::class,
        'meteo_concept_hidden_field_antispam.form_type_extension'
    )
            ->private();


    $services->set(
        'meteo_concept_hidden_field_antispam.hidden_field_antispam_form_type',
        \MeteoConcept\HiddenFieldAntispamBundle\Form\Type\HiddenFieldAntispamType::class
    )
             ->public()
             ->tag('form.type', ['alias' => 'hidden_field_antispam']);

    $services->alias(
        \MeteoConcept\HiddenFieldAntispamBundle\Form\TypeHiddenFieldAntispamType::class,
        'meteo_concept_hidden_field_antispam.hidden_field_antispam_form_type'
    )
            ->private();
};
