<?php

namespace App\Form\Maintenance;

use App\Dto\Form\Maintenance\JobDto;
use App\Enum\Maintenance\Status;
use App\Entity\Maintenance\Task;
use App\Entity\Vehicle;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class JobType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('vehicle', EntityType::class, [
                'class' => Vehicle::class,
                'choice_label' => function (Vehicle $vehicle) {
                    return $vehicle->getName() . ' - ' . $vehicle->getId();
                },
                'label' => 'Voertuig',
            ])
            ->add('tasks', EntityType::class, [
                'class' => Task::class,
                'choice_label' => function (Task $task) {
                    return $task->getName()->label() . ' - ' . $task->getId();
                },
                'multiple' => true,
                'expanded' => true,
                'label' => 'Onderhoudstype',
            ])
            ->add('dueDate', DateType::class, [
                'required' => true,
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'label' => 'Deadline'
            ])
            ->add('status', EnumType::class, [
                'class' => Status::class,
                'choice_label' => fn (Status $enum) => $enum->label(),
                'required' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => JobDto::class,
        ]);
    }
}
