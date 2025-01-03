<?php

namespace App\Command;

use App\Component\User\UserManager;
use App\Repository\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'roles:add-to-user',
    description: 'Add a short description for your command',
    aliases: ['r:add']
)]
class RolesAddToUserCommand extends Command
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly UserManager $userManager,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $idQuestion = new Question("Id kiriting: ");
        $roleQuestion = new Question("Role kiriting: ");
        $questionHelper = $this->getHelper('question');

        $user = null;
        $role = null;

        // $user qiymati null'ga teng bo'lsa aylanma ishga tushadi.
        while (!$user) {

            // Ushbu qatorda id kiritishni  so'ramoqdamiz, va uni $id o'zgaruvchanida saqlayabmiz.
            $id = $questionHelper->ask($input, $output, $idQuestion);

            // Bu yerda kiritilgan id'ga aloqador user'ni ba'zadan topib olinmoqda
            $user = $this->userRepository->find($id);

            // Agar bazada ushbu id'lik user mavjud bo'lmasa - ogohlantirish xabari chiqadi va while qayta ishga tushadi
            if (!$user) {
                $io->warning("Bunday user topilmadi");
            }
        }

        // Toki to'g'ri formatdagi ROLE kiritilmagunicha - qayta-qayta so'ralmoqda.
        while (!preg_match('/^ROLE_[A-Z]{4,}$/', $role)) {
            $role = $questionHelper->ask($input, $output, $roleQuestion);

            if (!preg_match('/^ROLE_[A-Z]{4,}$/', $role)) {
                $io->warning("Noto'g'ri role kiritmoqdasiz. Mos variant: ROLE_ABCD");
            }
        }

        // Bazadan topilgan user'da biz qo'shmoqchi bo'lgan role bor yoki yo'qligini tekshirayabmiz, agar user'da
        // avvaldan bunday ROLE mavjud bo'lmasa if ishlaydi.
        if (!in_array($role, $user->getRoles(), true)) {

            // O'zgaruvchan yaratayabmiz. user'da avvaldan mavjud bo'lgan ROLE'lar qiymatini o'zgaruvchanda saqlab oldik
            // Bu kod shunday ko'rinishga ega: $roles = ["ROLE_USER"];
            $roles = $user->getRoles();

            // Ushbu qatorda esa $roles ko'pligiga yangi qiymatni qo'shayabmiz.
            // Endi $roles'ni qiymati taxminan shunday ko'rinishda bo'ladi: $roles = ["ROLE_USER", "ROLE_ADMIN"];
            $roles[] = $role;

            // setRoles() orqali user'ning $roles qiymatini o'zgartirib, userManager orqali bazaga joyladik
            $user->setRoles($roles);
            $this->userManager->save($user, true);

            // Oxirida muvaffaqiyat xabarini chiqardik.
            $io->success("ROLE muvaffaqiyatli qo'shildi!!!");
            $io->block("Qarsaklarrr!!!", "DONE", prefix: '   ');
        }

        return Command::SUCCESS;
    }
}
