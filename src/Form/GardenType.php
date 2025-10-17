<?php

namespace App\Form;

use App\Entity\Garden;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;

class GardenType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Garden Name',
            ])
            ->add('location', TextType::class, [
                'label' => 'Location',
            ])
            ->add('status', CheckboxType::class, [
                'label'    => 'Active',
                'required' => false,
            ])
            ->add('visitdate', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Visit Date',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Garden::class, // ✅ bind this form to the Garden entity
        ]);
    }
}
