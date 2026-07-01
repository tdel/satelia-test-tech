<?php

namespace App\Form\Public;

use App\Entity\AnimalScore;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

use Symfony\Component\Validator\Constraints as Assert;

class AnimalFormType extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('username', TextType::class, [
                'label' => 'Your name',
                'constraints' => [
                    new Assert\NotBlank(),
                    new Assert\Length(max: 255, maxMessage: 'Your first name cannot be longer than {{ limit }} characters'),
                ]
            ])
            ->add('animalname', TextType::class, [
                'label' => 'Animal name',
                'constraints' => [
                    new Assert\NotBlank(),
                    new Assert\Length(max: 255, maxMessage: 'Your first name cannot be longer than {{ limit }} characters'),
                ]
            ])
            ->add('score', IntegerType::class, [
                'label' => 'Score',
                'constraints' => [
                    new Assert\Range(
                        min: AnimalScore::SCORE_MIN, max: AnimalScore::SCORE_MAX,
                    )
                ]
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Submit your score',
            ])
        ;
    }

}