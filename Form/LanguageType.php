<?php

namespace Rapsys\BlogBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LanguageType extends AbstractType {
	/**
	 * {@inheritdoc}
	 */
	public function buildForm(FormBuilderInterface $builder, array $options): void {
		$builder->add('iso6391')->add('iso6393')->add('created')->add('updated');
	}

	/**
	 * {@inheritdoc}
	 */
	public function configureOptions(OptionsResolver $resolver): void {
		$resolver->setDefaults(['data_class' => 'Rapsys\BlogBundle\Entity\Language']);
	}

	/**
	 * {@inheritdoc}
	 */
	public function getBlockPrefix() {
		return 'rapsysblog_language';
	}
}
