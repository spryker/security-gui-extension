<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SecurityGuiExtension\Dependency\Plugin;

use Symfony\Component\Form\FormBuilderInterface;

/**
 * Use this plugin interface for expanding the Back Office user password reset request form with additional fields.
 */
interface UserPasswordResetRequestFormExpanderPluginInterface
{
    /**
     * Specification:
     * - Expands the Back Office user password reset request form with additional fields (e.g. a CAPTCHA challenge field).
     * - Executed when the password reset request form is built.
     * - Returns the form builder with the existing fields unchanged.
     * - Executed by `ResetPasswordRequestForm::buildForm()` before the submit button is added.
     *
     * @api
     *
     * @param array<string, mixed> $options
     */
    public function expand(FormBuilderInterface $builder, array $options): FormBuilderInterface;
}
