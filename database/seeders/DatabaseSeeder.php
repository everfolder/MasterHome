<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ExecutorProfile;
use App\Models\ExecutorService;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderStage;
use App\Models\OrderStatusHistory;
use App\Models\Proposals;
use App\Models\Reviews;
use App\Models\Service;
use App\Models\Subcategory;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Заполнение базы тестовыми данными (без создания администратора).
     */
    public function run(): void
    {
        // 1. Категории, подкатегории и виды услуг
        $catalogData = [
            'Отделочные работы' => [
                'description' => 'Штукатурка, шпаклёвка, покраска стен, поклейка обоев и укладка плитки.',
                'subcategories' => [
                    'Малярные работы' => [
                        ['Покраска стен и потолков', 'Подготовка поверхности и покраска водоэмульсионной или акриловой краской.'],
                        ['Поклейка обоев', 'Поклейка флизелиновых, виниловых и бумажных обоев с подгонкой рисунка.'],
                    ],
                    'Укладка плитки и полов' => [
                        ['Укладка керамогранита', 'Облицовка стен и пола керамогранитом с затиркой швов.'],
                        ['Укладка ламината', 'Монтаж подложки и укладка ламината с установкой плинтусов.'],
                    ],
                ],
            ],
            'Электромонтажные работы' => [
                'description' => 'Разводка электропроводки, сборка щитов, установка розеток и освещения.',
                'subcategories' => [
                    'Проводка и щиты' => [
                        ['Замена электропроводки', 'Штробление стен, прокладка кабеля и расключение распредкоробок.'],
                        ['Сборка электрощита', 'Монтаж автоматов защиты, УЗО и реле напряжения.'],
                    ],
                    'Розетки и освещение' => [
                        ['Установка розеток и выключателей', 'Монтаж подрозетников и подключение электрофурнитуры.'],
                        ['Монтаж люстр и светильников', 'Установка потолочных люстр, спотов и светодиодной ленты.'],
                    ],
                ],
            ],
            'Сантехнические работы' => [
                'description' => 'Монтаж труб, установка смесителей, унитазов, ванн и водонагревателей.',
                'subcategories' => [
                    'Установка сантехники' => [
                        ['Установка смесителя', 'Демонтаж старого и монтаж нового смесителя с проверкой герметичности.'],
                        ['Установка унитаза и раковины', 'Монтаж и подключение санфаянса к водопроводу и канализации.'],
                    ],
                    'Трубы и отопление' => [
                        ['Разводка труб водоснабжения', 'Прокладка полипропиленовых или сшитых полиэтиленовых труб.'],
                    ],
                ],
            ],
            'Кровельные и фасадные работы' => [
                'description' => 'Монтаж кровли, утепление фасадов, установка водостоков.',
                'subcategories' => [
                    'Кровля' => [
                        ['Монтаж металлочерепицы', 'Устройство обрешётки, гидроизоляции и укладка металлочерепицы.'],
                    ],
                    'Фасады' => [
                        ['Утепление и отделка фасада', 'Монтаж утеплителя, армирующей сетки и декоративной штукатурки.'],
                    ],
                ],
            ],
        ];

        $categories = [];
        $subcategories = [];
        $services = [];

        foreach ($catalogData as $catTitle => $catInfo) {
            $cat = Category::firstOrCreate(
                ['title' => $catTitle],
                ['description' => $catInfo['description'], 'is_active' => true]
            );
            $categories[$catTitle] = $cat;

            foreach ($catInfo['subcategories'] as $subTitle => $srvList) {
                $sub = Subcategory::firstOrCreate(
                    ['category_id' => $cat->id, 'title' => $subTitle],
                    ['is_active' => true]
                );
                $subcategories[$subTitle] = $sub;

                foreach ($srvList as [$srvTitle, $srvDesc]) {
                    $srv = Service::firstOrCreate(
                        ['subcategory_id' => $sub->id, 'title' => $srvTitle],
                        ['description' => $srvDesc, 'is_active' => true]
                    );
                    $services[$srvTitle] = $srv;
                }
            }
        }

        // 2. Заказчики (role = 0) и Исполнители (role = 1). Пароль у всех: password123
        $passwordHash = md5('password123');

        $customer1 = User::firstOrCreate(
            ['login' => 'customer1'],
            [
                'fio' => 'Смирнов Алексей Петрович',
                'phone' => '89001112233',
                'email' => 'customer1@example.com',
                'role' => 0,
                'password' => $passwordHash,
            ]
        );

        $customer2 = User::firstOrCreate(
            ['login' => 'customer2'],
            [
                'fio' => 'Кузнецова Елена Сергеевна',
                'phone' => '89001112244',
                'email' => 'customer2@example.com',
                'role' => 0,
                'password' => $passwordHash,
            ]
        );

        $customer3 = User::firstOrCreate(
            ['login' => 'customer3'],
            [
                'fio' => 'Волков Дмитрий Андреевич',
                'phone' => '89001112255',
                'email' => 'customer3@example.com',
                'role' => 0,
                'password' => $passwordHash,
            ]
        );

        $executorsSeed = [
            [
                'login' => 'master1',
                'fio' => 'Иванов Сергей Николаевич',
                'phone' => '89002223311',
                'email' => 'master1@example.com',
                'category' => 'Отделочные работы',
                'org_name' => 'Бригада «РемСтройПро»',
                'city' => 'Москва',
                'description' => 'Выполняем комплексный и косметический ремонт квартир под ключ более 8 лет.',
                'status' => 'approved',
                'rejection_reason' => null,
            ],
            [
                'login' => 'master2',
                'fio' => 'Петров Андрей Викторович',
                'phone' => '89002223322',
                'email' => 'master2@example.com',
                'category' => 'Сантехнические работы',
                'org_name' => null,
                'city' => 'Нижний Новгород',
                'description' => 'Частный сантехник. Аккуратный монтаж труб, инсталляций и сантехники с гарантией.',
                'status' => 'approved',
                'rejection_reason' => null,
            ],
            [
                'login' => 'master3',
                'fio' => 'Соколов Максим Игоревич',
                'phone' => '89002223333',
                'email' => 'master3@example.com',
                'category' => 'Электромонтажные работы',
                'org_name' => 'ЭлектроСити',
                'city' => 'Нижний Новгород',
                'description' => 'Профессиональный электромонтаж в квартирах и загородных домах по ПУЭ.',
                'status' => 'approved',
                'rejection_reason' => null,
            ],
            [
                'login' => 'master4',
                'fio' => 'Морозов Илья Олегович',
                'phone' => '89002223344',
                'email' => 'master4@example.com',
                'category' => 'Кровельные и фасадные работы',
                'org_name' => 'КровляНН',
                'city' => 'Казань',
                'description' => 'Кровельные и фасадные работы любой сложности.',
                'status' => 'pending',
                'rejection_reason' => null,
            ],
            [
                'login' => 'master5',
                'fio' => 'Новиков Денис Павлович',
                'phone' => '89002223355',
                'email' => 'master5@example.com',
                'category' => 'Отделочные работы',
                'org_name' => null,
                'city' => 'Москва',
                'description' => 'Малярные работы и поклейка обоев.',
                'status' => 'rejected',
                'rejection_reason' => 'Уточните контактные данные и добавьте подробное описание опыта.',
            ],
        ];

        $execUsers = [];
        foreach ($executorsSeed as $item) {
            $u = User::firstOrCreate(
                ['login' => $item['login']],
                [
                    'fio' => $item['fio'],
                    'phone' => $item['phone'],
                    'email' => $item['email'],
                    'role' => 1,
                    'password' => $passwordHash,
                ]
            );
            $execUsers[$item['login']] = $u;

            ExecutorProfile::firstOrCreate(
                ['user_id' => $u->id],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'org_name' => $item['org_name'],
                    'city' => $item['city'],
                    'description' => $item['description'],
                    'contacts' => $item['phone'],
                    'avatar_path' => '',
                    'moderation_status' => $item['status'],
                    'rejection_reason' => $item['rejection_reason'],
                ]
            );
        }

        // 3. Услуги исполнителей
        $execServicesSeed = [
            ['master1', 'Покраска стен и потолков', 450, 'м²', 'Покраска в два слоя с грунтовкой и защитой мебели.'],
            ['master1', 'Укладка керамогранита', 1600, 'м²', 'Укладка плитки любого формата на пол и стены.'],
            ['master1', 'Укладка ламината', 550, 'м²', 'Ровная укладка ламината с подложкой и плинтусом.'],
            ['master2', 'Установка смесителя', 1800, 'услуга', 'Быстрая замена или установка нового смесителя.'],
            ['master2', 'Разводка труб водоснабжения', 12000, 'услуга', 'Разводка холодной и горячей воды под ключ.'],
            ['master3', 'Замена электропроводки', 950, 'м²', 'Полная замена проводки по квартире со штроблением.'],
            ['master3', 'Сборка электрощита', 6500, 'услуга', 'Сборка и расключение щита на 12–36 модулей.'],
        ];

        foreach ($execServicesSeed as [$login, $srvTitle, $price, $unit, $desc]) {
            ExecutorService::firstOrCreate(
                ['user_id' => $execUsers[$login]->id, 'service_id' => $services[$srvTitle]->id],
                [
                    'min_price' => $price,
                    'unit' => $unit,
                    'description' => $desc,
                    'image_path' => '',
                ]
            );
        }

        // 4. Заявки, отклики, этапы и отзывы (создаём, если заявок ещё нет)
        if (Order::count() === 0) {
            // Заявка 1: Открыта
            $o1 = Order::create([
                'customer_id' => $customer1->id,
                'category_id' => $categories['Отделочные работы']->id,
                'subcategory_id' => $subcategories['Малярные работы']->id,
                'title' => 'Покраска стен в гостиной 24 м²',
                'description' => 'Нужно освежить стены в гостиной: грунтовка и покраска в 2 слоя. Краска уже куплена.',
                'city' => 'Москва',
                'address' => 'ул. Тверская, д. 12, кв. 45',
                'start_date' => now()->addDays(2)->toDateString(),
                'end_date' => now()->addDays(6)->toDateString(),
                'budget_min' => 15000,
                'budget_max' => 25000,
                'status' => 'Открыта',
            ]);
            OrderStatusHistory::create([
                'order_id' => $o1->id,
                'user_id' => $customer1->id,
                'old_status' => null,
                'new_status' => 'Открыта',
                'comment' => 'Заявка создана заказчиком',
            ]);

            // Заявка 2: Открыта
            $o2 = Order::create([
                'customer_id' => $customer2->id,
                'category_id' => $categories['Электромонтажные работы']->id,
                'subcategory_id' => $subcategories['Розетки и освещение']->id,
                'title' => 'Установка 6 розеток и люстры на кухне',
                'description' => 'Требуется перенести пару розеток под технику и повесить потолочную люстру.',
                'city' => 'Нижний Новгород',
                'address' => 'ул. Белинского, д. 34, кв. 8',
                'start_date' => now()->addDays(1)->toDateString(),
                'end_date' => now()->addDays(3)->toDateString(),
                'budget_min' => 5000,
                'budget_max' => 9000,
                'status' => 'Открыта',
            ]);
            OrderStatusHistory::create([
                'order_id' => $o2->id,
                'user_id' => $customer2->id,
                'old_status' => null,
                'new_status' => 'Открыта',
                'comment' => 'Заявка создана заказчиком',
            ]);

            // Заявка 3: В работе (с этапами)
            $o3 = Order::create([
                'customer_id' => $customer2->id,
                'executor_id' => $execUsers['master3']->id,
                'category_id' => $categories['Электромонтажные работы']->id,
                'subcategory_id' => $subcategories['Проводка и щиты']->id,
                'title' => 'Замена проводки и сборка щита в двухкомнатной квартире',
                'description' => 'Полная замена алюминиевой проводки на медь, установка нового щита на 18 модулей.',
                'city' => 'Нижний Новгород',
                'address' => 'пр. Гагарина, д. 101, кв. 19',
                'start_date' => now()->subDays(3)->toDateString(),
                'end_date' => now()->addDays(7)->toDateString(),
                'budget_min' => 45000,
                'budget_max' => 65000,
                'status' => 'В работе',
            ]);
            Proposals::create([
                'order_id' => $o3->id,
                'executor_id' => $execUsers['master3']->id,
                'price' => 55000,
                'estimated_terms' => '7 дней',
                'description' => 'Штробление с пылесосом, прокладка кабеля ГОСТ, сборка щита ABB.',
                'comment' => 'Готов приступить завтра.',
                'status' => 'accepted',
            ]);
            OrderStage::create([
                'order_id' => $o3->id,
                'title' => 'Черновой электромонтаж и штробление',
                'description' => 'Прокладка кабельных трасс и установка подрозетников.',
                'planned_end_date' => now()->toDateString(),
                'actual_end_date' => now()->toDateString(),
                'price' => 35000,
                'status' => 'completed',
            ]);
            OrderStage::create([
                'order_id' => $o3->id,
                'title' => 'Сборка электрощита и проверка линий',
                'description' => 'Подключение автоматов, УЗО и тестирование нагрузки.',
                'planned_end_date' => now()->addDays(5)->toDateString(),
                'price' => 20000,
                'status' => 'in_progress',
            ]);

            // Заявка 4: Завершена + отзыв
            $o4 = Order::create([
                'customer_id' => $customer1->id,
                'executor_id' => $execUsers['master1']->id,
                'category_id' => $categories['Отделочные работы']->id,
                'subcategory_id' => $subcategories['Укладка плитки и полов']->id,
                'title' => 'Укладка керамогранита в прихожей и на кухне',
                'description' => 'Площадь 18 м², требуется ровная укладка и эпоксидная затирка.',
                'city' => 'Москва',
                'address' => 'ул. Профсоюзная, д. 58, кв. 112',
                'start_date' => now()->subDays(14)->toDateString(),
                'end_date' => now()->subDays(8)->toDateString(),
                'budget_min' => 25000,
                'budget_max' => 35000,
                'status' => 'Завершена',
            ]);
            Proposals::create([
                'order_id' => $o4->id,
                'executor_id' => $execUsers['master1']->id,
                'price' => 30000,
                'estimated_terms' => '5 дней',
                'description' => 'Выполним с использованием СВП и затиркой швов.',
                'status' => 'accepted',
            ]);
            OrderStage::create([
                'order_id' => $o4->id,
                'title' => 'Укладка плитки и затирка',
                'description' => 'Полный комплекс работ под ключ.',
                'planned_end_date' => now()->subDays(8)->toDateString(),
                'actual_end_date' => now()->subDays(8)->toDateString(),
                'price' => 30000,
                'status' => 'completed',
            ]);
            Reviews::create([
                'order_id' => $o4->id,
                'executor_id' => $execUsers['master1']->id,
                'customer_id' => $customer1->id,
                'rating' => 5,
                'comment' => 'Всё сделано ровно и в срок, мусор за собой убрали. Рекомендую!',
                'is_hidden' => false,
            ]);

            // Заявка 5: Завершена + отзыв (Сантехника)
            $o5 = Order::create([
                'customer_id' => $customer3->id,
                'executor_id' => $execUsers['master2']->id,
                'category_id' => $categories['Сантехнические работы']->id,
                'subcategory_id' => $subcategories['Установка сантехники']->id,
                'title' => 'Замена смесителя и сифона на кухне',
                'description' => 'Старый смеситель подтекает, нужно поставить новый и обновить сифон.',
                'city' => 'Нижний Новгород',
                'address' => 'ул. Родионова, д. 22, кв. 77',
                'start_date' => now()->subDays(6)->toDateString(),
                'end_date' => now()->subDays(5)->toDateString(),
                'budget_min' => 2500,
                'budget_max' => 4500,
                'status' => 'Завершена',
            ]);
            Proposals::create([
                'order_id' => $o5->id,
                'executor_id' => $execUsers['master2']->id,
                'price' => 3200,
                'estimated_terms' => '1 день',
                'description' => 'Демонтаж и установка нового смесителя с гарантией.',
                'status' => 'accepted',
            ]);
            OrderStage::create([
                'order_id' => $o5->id,
                'title' => 'Замена сантехники',
                'description' => 'Установка смесителя и сифона.',
                'planned_end_date' => now()->subDays(5)->toDateString(),
                'actual_end_date' => now()->subDays(5)->toDateString(),
                'price' => 3200,
                'status' => 'completed',
            ]);
            Reviews::create([
                'order_id' => $o5->id,
                'executor_id' => $execUsers['master2']->id,
                'customer_id' => $customer3->id,
                'rating' => 5,
                'comment' => 'Быстро приехал, всё аккуратно подключил.',
                'is_hidden' => false,
            ]);

            // Обращение в поддержку и уведомление
            Ticket::create([
                'user_id' => $customer1->id,
                'order_id' => $o1->id,
                'subject' => 'Вопрос по добавлению фото к заявке',
                'description' => 'Подскажите, можно ли добавить дополнительные фотографии после публикации заявки?',
                'status' => 'new',
            ]);

            Notification::create([
                'user_id' => $execUsers['master1']->id,
                'type' => 'review',
                'message' => 'Вы получили новый отзыв с оценкой 5★ по заказу «Укладка керамогранита в прихожей и на кухне»',
                'is_read' => false,
            ]);
        }
    }
}
