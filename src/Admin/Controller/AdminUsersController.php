<?php

declare(strict_types=1);

namespace App\Admin\Controller;

use App\Admin\Controller\AdminAbstractController;
use App\Repository\UsersListRepository;

class AdminUsersController extends AdminAbstractController
{
    private const USER_IS_BLOCKED = 1;

    public function __construct(private UsersListRepository $usersListRepository)
    {
    }

    public function showUsers(): void
    {
        $users = $this->usersListRepository->fetchPage();
        $countNewUsersThisMonth = $this->usersListRepository->countNewUsersThisMonth();

        $countAdministrators = count(array_filter($users, fn (array $u) => (string) $u['role'] === 'admin'));
        $countBlockedUsers = count(array_filter($users, fn ($u) => (int) $u['is_blocked'] === self::USER_IS_BLOCKED));
        $countUsers = count($users);


        $this->render('pages/users', [
            'users' => $users,
            'countAdministrators' => $countAdministrators,
            'countUsers' => $countUsers,
            'countBlockedUsers' => $countBlockedUsers,
            'countNewUsersThisMonth' => $countNewUsersThisMonth,
        ]);
    }
}
