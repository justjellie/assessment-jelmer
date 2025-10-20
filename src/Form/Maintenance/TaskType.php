<?php

namespace App\Form\Maintenance;

use App\Dto\Form\Maintenance\TaskDto;
use App\Entity\Maintenance\Task;
use App\Enum\Maintenance\Task as MaintenanceTask;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TaskType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', EnumType::class, [
                'class' => MaintenanceTask::class,
                'required' => true,
                'choice_label' => fn (MaintenanceTask $enum) => $enum->label(),
                'constraints' => [
                    new Assert\NotBlank(),
                ],
            ])
            ->add('intervalKm', IntegerType::class, [
                'required' => true,
                'attr' => ['min' => 0],
            ])
            ->add('intervalDays', IntegerType::class, [
                'required' => true,
                'attr' => ['min' => 0],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TaskDto::class,
        ]);
    }
}
