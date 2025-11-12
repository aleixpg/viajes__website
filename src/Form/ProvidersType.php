<?php

namespace App\Form;

use App\Entity\Provider;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use App\Enum\ProviderType;

class ProvidersType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nombre',
                'attr' => [
                    'placeholder' => 'Ingrese el nombre del proveedor',
                    'class' => 'form-control',
                    'required' => true,
                ],
            ])
            ->add('mail', EmailType::class, [
                'label' => 'Correo electrónico',
                'attr' => [
                    'placeholder' => 'Ingrese el correo electrónico del proveedor',
                    'class' => 'form-control',
                    'required' => true,
                ],
            ])
            ->add('phone', TextType::class, [
                'label' => 'Teléfono',
                'attr' => [
                    'placeholder' => 'Ingrese el teléfono del proveedor',
                    'class' => 'form-control',
                    'required' => true,
                ],
            ])
            ->add('type', ChoiceType::class, [
                'label' => 'Tipo de proveedor',
                'choices' => [
                    'Hotel' => ProviderType::HOTEL,
                    'Crucero' => ProviderType::CRUCERO,
                    'Estación de Esquí' => ProviderType::ESQUI,
                    'Parque Temático' => ProviderType::PARQUE,
                ],
                'attr' => [
                    'placeholder' => 'Seleccione el tipo de proveedor',
                    'class' => 'form-control',
                    'required' => true,
                ],
            ])
            ->add('active', CheckboxType::class, [
                'label' => 'Activo',
                'required' => false,
                'attr' => [
                    'class' => 'form-check-input',
                ],
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Guardar',
                'attr' => [
                    'class' => 'btn btn-primary',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Provider::class,
        ]);
    }
}
