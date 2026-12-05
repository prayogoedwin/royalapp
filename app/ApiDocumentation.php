<?php

namespace App;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'LoginRequest',
    required: ['email', 'password'],
    properties: [
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'superadmin@royalapp.com'),
        new OA\Property(property: 'password', type: 'string', example: 'password'),
        new OA\Property(property: 'fcm_token', type: 'string', nullable: true, example: 'fcm-device-token'),
        new OA\Property(property: 'platform', type: 'string', nullable: true, example: 'android'),
    ]
)]
#[OA\Schema(
    schema: 'UpdateProfileRequest',
    required: ['name', 'email'],
    properties: [
        new OA\Property(property: 'name', type: 'string', example: 'Joko Santoso'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'joko@royalapp.com'),
    ]
)]
#[OA\Schema(
    schema: 'UpdatePasswordRequest',
    required: ['current_password', 'password', 'password_confirmation'],
    properties: [
        new OA\Property(property: 'current_password', type: 'string', example: 'old-password'),
        new OA\Property(property: 'password', type: 'string', example: 'new-password-123'),
        new OA\Property(property: 'password_confirmation', type: 'string', example: 'new-password-123'),
    ]
)]
#[OA\Schema(
    schema: 'OrderReportRequest',
    properties: [
        new OA\Property(property: 'km_awal', type: 'number', format: 'float', example: 145458),
        new OA\Property(property: 'km_akhir', type: 'number', format: 'float', example: 150480),
        new OA\Property(property: 'saldo_etoll_before', type: 'number', format: 'float', example: 20000),
        new OA\Property(property: 'saldo_etoll_after', type: 'number', format: 'float', example: 15000),
        new OA\Property(property: 'notes', type: 'string', example: 'Pasien diturunkan dengan aman'),
        new OA\Property(property: 'order_status_id', type: 'integer', example: 3),
    ]
)]
#[OA\Schema(
    schema: 'OrderEtollRequest',
    properties: [
        new OA\Property(property: 'amount', type: 'number', format: 'float', example: 5000),
        new OA\Property(property: 'receipt_photo', type: 'string', format: 'binary'),
    ]
)]
#[OA\Schema(
    schema: 'CategoryItem',
    properties: [
        new OA\Property(property: 'value', type: 'string', example: 'solar'),
        new OA\Property(property: 'label', type: 'string', example: 'Solar/BBM'),
    ]
)]
#[OA\Schema(
    schema: 'OrderDetailData',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'order_number', type: 'string', example: 'RA.0001'),
        new OA\Property(property: 'division_id', type: 'integer', example: 1),
        new OA\Property(property: 'order_status_id', type: 'integer', example: 3),
        new OA\Property(property: 'customer_name', type: 'string', example: 'Budi'),
        new OA\Property(property: 'pickup_address', type: 'string', example: 'Jakarta'),
        new OA\Property(property: 'pickup_latitude', type: 'number', nullable: true, example: -6.2088),
        new OA\Property(property: 'pickup_longitude', type: 'number', nullable: true, example: 106.8456),
        new OA\Property(property: 'pickup_maps_url', type: 'string', nullable: true, example: 'https://www.google.com/maps/search/?api=1&query=-6.2088,106.8456'),
        new OA\Property(property: 'destination_address', type: 'string', example: 'Bandung'),
        new OA\Property(property: 'destination_latitude', type: 'number', nullable: true, example: -6.9175),
        new OA\Property(property: 'destination_longitude', type: 'number', nullable: true, example: 107.6191),
        new OA\Property(property: 'destination_maps_url', type: 'string', nullable: true, example: 'https://www.google.com/maps/search/?api=1&query=-6.9175,107.6191'),
        new OA\Property(property: 'pickup_datetime', type: 'string', format: 'date-time'),
        new OA\Property(property: 'payment_proof', type: 'string', nullable: true, example: 'uploads/2026/10/order-payment-proof/bukti.jpg'),
        new OA\Property(property: 'foto_bukti_pembayaran', type: 'string', nullable: true, example: 'uploads/2026/10/order-payment-proof/bukti.jpg'),
        new OA\Property(property: 'foto_bukti_pembayaran_url', type: 'string', nullable: true, example: 'https://example.test/storage/uploads/2026/10/order-payment-proof/bukti.jpg'),
        new OA\Property(
            property: 'order_ambulance',
            type: 'object',
            nullable: true,
            properties: [
                new OA\Property(property: 'patient_name', type: 'string', nullable: true, example: 'Budi Santoso'),
                new OA\Property(property: 'patient_condition', type: 'string', nullable: true, example: 'Lemah'),
                new OA\Property(property: 'medical_needs', type: 'string', nullable: true, example: 'Kursi roda'),
            ]
        ),
        new OA\Property(
            property: 'order_towing',
            type: 'object',
            nullable: true,
            properties: [
                new OA\Property(property: 'car_type', type: 'string', nullable: true, example: 'SUV'),
                new OA\Property(property: 'car_condition', type: 'string', nullable: true, example: 'Mogok'),
                new OA\Property(property: 'car_color', type: 'string', nullable: true, example: 'Hitam'),
                new OA\Property(property: 'nopol', type: 'string', nullable: true, example: 'B 1234 XYZ'),
                new OA\Property(property: 'chassis_number', type: 'string', nullable: true, example: 'MHKA1BA1PJK123456'),
                new OA\Property(property: 'receiver_name', type: 'string', nullable: true, example: 'Andi Penerima'),
                new OA\Property(property: 'receiver_phone', type: 'string', nullable: true, example: '0812999888'),
                new OA\Property(property: 'payment_requirement', type: 'string', nullable: true, example: 'Bayar di tempat'),
                new OA\Property(property: 'notes', type: 'string', nullable: true, example: 'Kunci di satpam'),
            ]
        ),
        new OA\Property(property: 'order_report', type: 'object', nullable: true),
        new OA\Property(property: 'order_etoll_transactions', type: 'array', items: new OA\Items(type: 'object')),
        new OA\Property(property: 'order_expenses', type: 'array', items: new OA\Items(type: 'object')),
        new OA\Property(property: 'order_photos', type: 'array', items: new OA\Items(type: 'object')),
        new OA\Property(property: 'order_vehicle_issues', type: 'array', items: new OA\Items(type: 'object')),
    ]
)]
class ApiDocumentation
{
    #[OA\Post(
        path: '/api/login',
        tags: ['Auth'],
        summary: 'Login',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/LoginRequest')),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function login(): void {}

    #[OA\Post(
        path: '/api/logout',
        tags: ['Auth'],
        summary: 'Logout (optional fcm_token removes this device)',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(content: new OA\JsonContent(
            properties: [new OA\Property(property: 'fcm_token', type: 'string', nullable: true)]
        )),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function logout(): void {}

    #[OA\Post(
        path: '/api/device-token',
        tags: ['Auth'],
        summary: 'Register FCM device token',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(
            required: ['fcm_token'],
            properties: [
                new OA\Property(property: 'fcm_token', type: 'string'),
                new OA\Property(property: 'platform', type: 'string', nullable: true, example: 'android'),
            ]
        )),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function storeDeviceToken(): void {}

    #[OA\Post(
        path: '/api/device-token/refresh',
        tags: ['Auth'],
        summary: 'Refresh FCM token (replace old token with new one)',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(
            required: ['fcm_token'],
            properties: [
                new OA\Property(property: 'fcm_token', type: 'string', description: 'Token FCM baru'),
                new OA\Property(property: 'old_fcm_token', type: 'string', nullable: true, description: 'Token FCM lama yang diganti'),
                new OA\Property(property: 'platform', type: 'string', nullable: true, example: 'android'),
            ]
        )),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function refreshDeviceToken(): void {}

    #[OA\Delete(
        path: '/api/device-token',
        tags: ['Auth'],
        summary: 'Remove FCM device token',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(
            required: ['fcm_token'],
            properties: [new OA\Property(property: 'fcm_token', type: 'string')]
        )),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function destroyDeviceToken(): void {}

    #[OA\Get(
        path: '/api/profile',
        tags: ['Profile'],
        summary: 'Get profile (includes roles + position from employee; empty position array if no employee)',
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'OK',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Success'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 12),
                                new OA\Property(property: 'name', type: 'string', example: 'Ridho Driver'),
                                new OA\Property(property: 'email', type: 'string', example: 'ridhodriver@gmail.com'),
                                new OA\Property(
                                    property: 'roles',
                                    type: 'array',
                                    items: new OA\Items(
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 10),
                                            new OA\Property(property: 'name', type: 'string', example: 'Coordinator'),
                                            new OA\Property(property: 'key', type: 'string', example: 'coordinator'),
                                        ]
                                    )
                                ),
                                new OA\Property(
                                    property: 'position',
                                    description: 'Position from employee relation. Empty array [] when user has no employee row or no position.',
                                    oneOf: [
                                        new OA\Schema(
                                            type: 'object',
                                            properties: [
                                                new OA\Property(property: 'id', type: 'integer', example: 8),
                                                new OA\Property(property: 'nama', type: 'string', example: 'Driver'),
                                                new OA\Property(property: 'key', type: 'string', example: 'driver'),
                                            ]
                                        ),
                                        new OA\Schema(type: 'array', items: new OA\Items, example: []),
                                    ]
                                ),
                            ]
                        ),
                    ]
                )
            ),
        ]
    )]
    public function profile(): void {}

    #[OA\Put(
        path: '/api/profile',
        tags: ['Profile'],
        summary: 'Update profile',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateProfileRequest')),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function updateProfile(): void {}

    #[OA\Put(
        path: '/api/profile/password',
        tags: ['Profile'],
        summary: 'Update password',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdatePasswordRequest')),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function updatePassword(): void {}

    #[OA\Get(path: '/api/stats/orders/total', tags: ['Stats'], summary: 'Count current-month orders by user for every status (cached)', security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function totalOrders(): void {}

    #[OA\Get(path: '/api/stats/tasks/total', tags: ['Stats'], summary: 'Count total and pending tasks by user', security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function totalTasks(): void {}

    #[OA\Get(path: '/api/tasks', tags: ['Tasks'], summary: 'List tasks assigned to logged-in employee', security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function tasksIndex(): void {}

    #[OA\Get(path: '/api/tasks/{task}', tags: ['Tasks'], summary: 'Task detail assigned to logged-in employee', security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function tasksShow(): void {}

    #[OA\Post(
        path: '/api/absensi/masuk',
        tags: ['Absensi'],
        summary: 'Absen masuk',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(properties: [
                    new OA\Property(property: 'tanggal', type: 'string', format: 'date', example: '2026-04-09'),
                    new OA\Property(property: 'jam_masuk', type: 'string', example: '08:00'),
                    new OA\Property(property: 'lat', type: 'number', format: 'float', example: -6.200000),
                    new OA\Property(property: 'lng', type: 'number', format: 'float', example: 106.816666),
                    new OA\Property(property: 'keterangan', type: 'string', example: 'Masuk shift pagi'),
                    new OA\Property(property: 'foto_masuk', type: 'string', format: 'binary'),
                ])
            )
        ),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function absensiMasuk(): void {}

    #[OA\Post(
        path: '/api/absensi/pulang',
        tags: ['Absensi'],
        summary: 'Absen pulang',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(properties: [
                    new OA\Property(property: 'tanggal', type: 'string', format: 'date', example: '2026-04-09'),
                    new OA\Property(property: 'jam_pulang', type: 'string', example: '17:00'),
                    new OA\Property(property: 'lat', type: 'number', format: 'float', example: -6.200000),
                    new OA\Property(property: 'lng', type: 'number', format: 'float', example: 106.816666),
                    new OA\Property(property: 'keterangan', type: 'string', example: 'Pulang shift pagi'),
                    new OA\Property(property: 'foto_pulang', type: 'string', format: 'binary'),
                ])
            )
        ),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function absensiPulang(): void {}

    #[OA\Get(
        path: '/api/absensi/latest',
        tags: ['Absensi'],
        summary: 'Lihat absensi masuk/pulang terakhir (bukan hari ini-only)',
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function absensiLatest(): void {}

    #[OA\Get(
        path: '/api/absensi/rekap-bulanan',
        tags: ['Absensi'],
        summary: 'Rekap absensi per bulan (default bulan ini)',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'month', in: 'query', required: false, schema: new OA\Schema(type: 'integer', example: 4)),
            new OA\Parameter(name: 'year', in: 'query', required: false, schema: new OA\Schema(type: 'integer', example: 2026)),
        ],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function absensiRecapBulanan(): void {}

    #[OA\Post(
        path: '/api/lokasi-terkini',
        tags: ['Lokasi'],
        summary: 'Kirim koordinat terkini dari HP. user_id, employee_id, dan created_at diisi server.',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['latitude', 'longitude'],
                properties: [
                    new OA\Property(property: 'latitude', type: 'number', format: 'float', example: -6.2088),
                    new OA\Property(property: 'longitude', type: 'number', format: 'float', example: 106.8456),
                    new OA\Property(property: 'lat', type: 'number', format: 'float', description: 'Alias latitude'),
                    new OA\Property(property: 'lng', type: 'number', format: 'float', description: 'Alias longitude'),
                    new OA\Property(property: 'waktu_hp', type: 'string', example: '2026-10-28 15:20:00', description: 'Waktu jam HP. Opsional.'),
                ],
                example: [
                    'latitude' => -6.2088,
                    'longitude' => 106.8456,
                    'waktu_hp' => '2026-10-28 15:20:00',
                ]
            )
        ),
        responses: [new OA\Response(
            response: 200,
            description: 'created_at = waktu server',
            content: new OA\JsonContent(properties: [
                new OA\Property(property: 'status', type: 'boolean', example: true),
                new OA\Property(property: 'message', type: 'string', example: 'Lokasi terkini disimpan.'),
                new OA\Property(property: 'data', properties: [
                    new OA\Property(property: 'id', type: 'integer', example: 1),
                    new OA\Property(property: 'user_id', type: 'integer', example: 12),
                    new OA\Property(property: 'employee_id', type: 'integer', example: 8),
                    new OA\Property(property: 'latitude', type: 'number', example: -6.2088),
                    new OA\Property(property: 'longitude', type: 'number', example: 106.8456),
                    new OA\Property(property: 'waktu_hp', type: 'string', example: '2026-10-28 15:20:00', description: 'Waktu jam HP'),
                    new OA\Property(property: 'created_at', type: 'string', example: '2026-10-28 15:20:03', description: 'Waktu server'),
                    new OA\Property(property: 'interval_menit', type: 'integer', example: 10),
                    new OA\Property(property: 'maps_url', type: 'string'),
                ]),
            ])
        )]
    )]
    public function lokasiTerkiniStore(): void {}

    #[OA\Get(
        path: '/api/order-statuses',
        tags: ['Orders'],
        summary: 'Get order statuses',
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function orderStatuses(): void {}

    #[OA\Get(
        path: '/api/order-expense-categories',
        tags: ['Orders'],
        summary: 'Get order expense categories',
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function orderExpenseCategories(): void {}

    #[OA\Get(
        path: '/api/order-issue-categories',
        tags: ['Orders'],
        summary: 'Get order issue categories',
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function orderIssueCategories(): void {}

    #[OA\Get(
        path: '/api/master/roles',
        tags: ['Master'],
        summary: 'List roles',
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function masterRoles(): void {}

    #[OA\Get(
        path: '/api/master/positions',
        tags: ['Master'],
        summary: 'List positions',
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'OK',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Success'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 8),
                                    new OA\Property(property: 'nama', type: 'string', example: 'Driver'),
                                    new OA\Property(property: 'key', type: 'string', example: 'driver'),
                                ]
                            )
                        ),
                    ]
                )
            ),
        ]
    )]
    public function masterPositions(): void {}

    #[OA\Get(
        path: '/api/orders',
        tags: ['Orders'],
        summary: 'Get order by user with pagination and status filter',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', example: 1)),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', example: 15)),
            new OA\Parameter(name: 'order_status_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer', example: 3)),
            new OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string', example: 'Done')),
        ],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function orders(): void {}

    #[OA\Get(
        path: '/api/orders/{order}',
        tags: ['Orders'],
        summary: 'Detail order',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'OK',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Success'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/OrderDetailData'),
                    ]
                )
            ),
        ]
    )]
    public function orderDetail(): void {}

    #[OA\Post(
        path: '/api/orders/bukti-pembayaran',
        tags: ['Orders'],
        summary: 'Upload 1 foto bukti pembayaran',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['id_order', 'foto_bukti_pembayaran'],
                    properties: [
                        new OA\Property(property: 'id_order', type: 'integer', example: 1),
                        new OA\Property(property: 'foto_bukti_pembayaran', type: 'string', format: 'binary'),
                    ]
                )
            )
        ),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function storePaymentProof(): void {}

    #[OA\Get(
        path: '/api/orders/{order}/surat-jalan',
        tags: ['Orders'],
        summary: 'Surat Jalan HTML web view (Bearer token or ?token=)',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
            new OA\Parameter(name: 'token', in: 'query', required: false, description: 'Sanctum token for WebView if Authorization header is not sent', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'HTML'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Order not found'),
        ]
    )]
    public function orderSuratJalan(): void {}

    #[OA\Post(
        path: '/api/orders/{order}/surat-jalan',
        tags: ['Orders'],
        summary: 'Simpan checklist perlengkapan dan tanda tangan surat jalan',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
            new OA\Parameter(name: 'token', in: 'query', required: false, description: 'Sanctum token for WebView if Authorization header is not sent', schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['items'],
                properties: [
                    new OA\Property(
                        property: 'items',
                        type: 'array',
                        items: new OA\Items(
                            properties: [
                                new OA\Property(property: 'name', type: 'string', example: 'Kunci Kontak'),
                                new OA\Property(property: 'status', type: 'string', example: 'ada', enum: ['ada', 'tidak']),
                            ]
                        )
                    ),
                    new OA\Property(
                        property: 'signatures',
                        properties: [
                            new OA\Property(property: 'pengirim', type: 'string', example: 'data:image/png;base64,...'),
                            new OA\Property(property: 'penerima', type: 'string'),
                            new OA\Property(property: 'driver', type: 'string'),
                        ]
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'OK, returns public_url and wa_url'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Order not found'),
        ]
    )]
    public function saveOrderSuratJalan(): void {}

    #[OA\Get(path: '/api/orders/{order}/photos', tags: ['Order Photos'], summary: 'List photos', security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'OK')])]
    #[OA\Post(
        path: '/api/orders/{order}/photos',
        tags: ['Order Photos'],
        summary: 'Create photo',
        security: [['sanctum' => []]],
        parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['photo'],
                    properties: [
                        new OA\Property(property: 'title', type: 'string', example: 'Foto Unit'),
                        new OA\Property(property: 'description', type: 'string', example: 'Foto sebelum berangkat'),
                        new OA\Property(property: 'photo', type: 'string', format: 'binary'),
                    ]
                )
            )
        ),
        responses: [new OA\Response(response: 201, description: 'Created')]
    )]
    #[OA\Post(
        path: '/api/orders/{order}/photos/{photo}',
        tags: ['Order Photos'],
        summary: 'Update photo',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'photo', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'Foto Unit Update'),
                    new OA\Property(property: 'description', type: 'string', example: 'Foto update'),
                    new OA\Property(property: 'photo', type: 'string', format: 'binary'),
                ])
            )
        ),
        responses: [new OA\Response(response: 200, description: 'Updated')]
    )]
    #[OA\Delete(path: '/api/orders/{order}/photos/{photo}', tags: ['Order Photos'], summary: 'Delete photo', security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer')), new OA\Parameter(name: 'photo', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function orderPhotos(): void {}

    #[OA\Get(path: '/api/orders/{order}/expenses', tags: ['Order Expenses'], summary: 'List expenses', security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'OK')])]
    #[OA\Post(
        path: '/api/orders/{order}/expenses',
        tags: ['Order Expenses'],
        summary: 'Create expense',
        security: [['sanctum' => []]],
        parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['expense_category', 'amount'],
                    properties: [
                        new OA\Property(property: 'expense_category', type: 'string', example: 'solar'),
                        new OA\Property(property: 'description', type: 'string', example: 'Isi BBM'),
                        new OA\Property(property: 'amount', type: 'number', format: 'float', example: 250000),
                        new OA\Property(property: 'receipt_photo', type: 'string', format: 'binary'),
                    ]
                )
            )
        ),
        responses: [new OA\Response(response: 201, description: 'Created')]
    )]
    #[OA\Put(path: '/api/orders/{order}/expenses/{expense}', tags: ['Order Expenses'], summary: 'Update expense', security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer')), new OA\Parameter(name: 'expense', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'OK')])]
    #[OA\Delete(path: '/api/orders/{order}/expenses/{expense}', tags: ['Order Expenses'], summary: 'Delete expense', security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer')), new OA\Parameter(name: 'expense', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function orderExpenses(): void {}

    #[OA\Put(
        path: '/api/orders/{order}/report',
        tags: ['Order Report'],
        summary: 'Update order report. Waktu selesai diisi server saat status Done.',
        security: [['sanctum' => []]],
        parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(required: false, content: new OA\JsonContent(ref: '#/components/schemas/OrderReportRequest')),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function orderReport(): void {}

    #[OA\Get(path: '/api/orders/{order}/etolls', tags: ['Order Etoll'], summary: 'List etoll transactions', security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'OK')])]
    #[OA\Post(
        path: '/api/orders/{order}/etolls',
        tags: ['Order Etoll'],
        summary: 'Create etoll transaction (amount per gate + receipt)',
        security: [['sanctum' => []]],
        parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['amount'],
                    properties: [
                        new OA\Property(property: 'amount', type: 'number', format: 'float', example: 5000),
                        new OA\Property(property: 'receipt_photo', type: 'string', format: 'binary'),
                    ]
                )
            )
        ),
        responses: [new OA\Response(response: 201, description: 'Created')]
    )]
    #[OA\Put(
        path: '/api/orders/{order}/etolls/{trx}',
        tags: ['Order Etoll'],
        summary: 'Update etoll transaction (amount per gate + receipt)',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'trx', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    properties: [
                        new OA\Property(property: 'amount', type: 'number', format: 'float', example: 5000),
                        new OA\Property(property: 'receipt_photo', type: 'string', format: 'binary'),
                    ]
                )
            )
        ),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    #[OA\Delete(path: '/api/orders/{order}/etolls/{trx}', tags: ['Order Etoll'], summary: 'Delete etoll transaction', security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer')), new OA\Parameter(name: 'trx', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function orderEtolls(): void {}

    #[OA\Get(path: '/api/orders/{order}/vehicle-issues', tags: ['Order Vehicle Issues'], summary: 'List vehicle issues', security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'OK')])]
    #[OA\Post(
        path: '/api/orders/{order}/vehicle-issues',
        tags: ['Order Vehicle Issues'],
        summary: 'Create vehicle issue',
        security: [['sanctum' => []]],
        parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['issue_category', 'description', 'priority'],
                    properties: [
                        new OA\Property(property: 'issue_category', type: 'string', enum: ['mechanical', 'body', 'interior', 'safety', 'medical_equipment', 'other'], example: 'other'),
                        new OA\Property(property: 'description', type: 'string', example: 'Rem tidak pakem'),
                        new OA\Property(property: 'priority', type: 'string', example: 'high'),
                        new OA\Property(property: 'issue_photo', type: 'string', format: 'binary'),
                        new OA\Property(property: 'repair_photo', type: 'string', format: 'binary'),
                    ]
                )
            )
        ),
        responses: [new OA\Response(response: 201, description: 'Created')]
    )]
    #[OA\Post(
        path: '/api/orders/{order}/vehicle-issues/{issue}',
        tags: ['Order Vehicle Issues'],
        summary: 'Update vehicle issue (prefer POST multipart; PUT also supported)',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'issue', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    properties: [
                        new OA\Property(property: 'issue_category', type: 'string', enum: ['mechanical', 'body', 'interior', 'safety', 'medical_equipment', 'other'], example: 'other'),
                        new OA\Property(property: 'description', type: 'string', example: 'Tambah angin'),
                        new OA\Property(property: 'priority', type: 'string', enum: ['low', 'medium', 'high', 'urgent'], example: 'low'),
                        new OA\Property(property: 'issue_photo', type: 'string', format: 'binary'),
                        new OA\Property(property: 'repair_photo', type: 'string', format: 'binary'),
                    ]
                )
            )
        ),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    #[OA\Put(
        path: '/api/orders/{order}/vehicle-issues/{issue}',
        tags: ['Order Vehicle Issues'],
        summary: 'Update vehicle issue',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'issue', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'issue_category', type: 'string', enum: ['mechanical', 'body', 'interior', 'safety', 'medical_equipment', 'other'], example: 'other'),
                        new OA\Property(property: 'description', type: 'string', example: 'Tambah angin'),
                        new OA\Property(property: 'priority', type: 'string', enum: ['low', 'medium', 'high', 'urgent'], example: 'low'),
                    ]
                ),
                new OA\MediaType(
                    mediaType: 'multipart/form-data',
                    schema: new OA\Schema(
                        properties: [
                            new OA\Property(property: 'issue_category', type: 'string', enum: ['mechanical', 'body', 'interior', 'safety', 'medical_equipment', 'other'], example: 'other'),
                            new OA\Property(property: 'description', type: 'string', example: 'Tambah angin'),
                            new OA\Property(property: 'priority', type: 'string', enum: ['low', 'medium', 'high', 'urgent'], example: 'low'),
                            new OA\Property(property: 'issue_photo', type: 'string', format: 'binary'),
                            new OA\Property(property: 'repair_photo', type: 'string', format: 'binary'),
                        ]
                    )
                ),
            ]
        ),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    #[OA\Delete(path: '/api/orders/{order}/vehicle-issues/{issue}', tags: ['Order Vehicle Issues'], summary: 'Delete vehicle issue', security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'order', in: 'path', required: true, schema: new OA\Schema(type: 'integer')), new OA\Parameter(name: 'issue', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function orderVehicleIssues(): void {}
}
