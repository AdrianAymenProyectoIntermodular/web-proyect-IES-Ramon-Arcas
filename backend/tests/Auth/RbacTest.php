<?php

declare(strict_types=1);

namespace Tests\Auth;

use App\Auth\Rbac;
use PHPUnit\Framework\TestCase;

final class RbacTest extends TestCase
{
    public function testEditorCannotManageUsers(): void
    {
        $this->assertFalse(Rbac::can('editor', 'usuarios'));
        $this->assertTrue(Rbac::can('admin', 'usuarios'));
    }

    public function testSecretariaCanManageContactosButNotPaginas(): void
    {
        $this->assertTrue(Rbac::can('secretaria', 'contactos'));
        $this->assertFalse(Rbac::can('secretaria', 'paginas'));
    }

    /** Datos personales de cita previa/trámites: solo secretaría y admin. */
    public function testSolicitudesSecretariaOnlyForSecretariaAndAdmin(): void
    {
        $this->assertTrue(Rbac::can('secretaria', 'solicitudes_secretaria'));
        $this->assertTrue(Rbac::can('admin', 'solicitudes_secretaria'));
        $this->assertFalse(Rbac::can('editor', 'solicitudes_secretaria'));
    }

    public function testProgramasForEditorialRolesOnly(): void
    {
        $this->assertTrue(Rbac::can('editor', 'programas'));
        $this->assertFalse(Rbac::can('secretaria', 'programas'));
    }

    public function testUnknownResourceDenied(): void
    {
        $this->assertFalse(Rbac::can('admin', 'recurso_inventado'));
    }
}
