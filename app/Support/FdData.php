<?php

namespace App\Support;

/**
 * Canonical mock data for the Food Truck template — mirrors
 * foodtruck/react src/data/{categories,menu,orders,query}.ts.
 *
 * Raw values (slugs, prices, numbers) live here; human labels render via the JS
 * i18n bundle (category names, item names/descriptions, add-on labels, statuses,
 * weekdays…). The resolved arrays are serialized into the page (window.FD) so the
 * Alpine stores (fd-shop: menu/orders/stops, fd-cart) read the same source.
 */
class FdData
{
    /** Curated Unsplash sets por tema (IDs verificados): street food → burgers/pratos, pessoas → avatares. */
    private const IMG = [
        'food' => ['1550547660-d9450f859349', '1542574271-7f3b92e6c821', '1571091718767-18b5b1457add', '1550317138-10000687a72b', '1606131731446-5568d87113aa', '1414235077428-338989a2e8c0', '1546069901-ba9599a7e63c', '1484980972926-edee96e0960d', '1482049016688-2d3e1b311543', '1513104890138-7c749659a591'],
        'people' => ['1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d', '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2'],
    ];

    private static function imgHash(string $s): int
    {
        $h = 0;
        $len = strlen($s);
        for ($i = 0; $i < $len; $i++) {
            $h = ($h * 31 + ord($s[$i])) & 0xFFFFFFFF;
        }
        return $h;
    }

    private static function imgCategory(string $seed): string
    {
        $s = strtolower($seed);
        if (preg_match('/agent|client|user|person|team|member|author|testi|review|avatar|profile|staff/', $s)) return 'people';
        return 'food';
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    /** Photo URL relevante ao conteúdo (determinístico via slug + index). */
    public static function photoUrl(string $slug, int $i, int $w = 640, int $h = 480): string
    {
        $ids = self::IMG[self::imgCategory($slug)] ?? self::IMG['food'];
        return self::unsplash($ids[self::imgHash("{$slug}-{$i}") % count($ids)], $w, $h);
    }

    private static function img(string $seed): string
    {
        return self::photoUrl($seed, 0);
    }

    /** Menu categories, in tab/section order. @return list<array<string,mixed>> */
    public static function categories(): array
    {
        return [
            ['id' => 'burgers', 'slug' => 'burgers', 'icon' => 'burger', 'order' => 1],
            ['id' => 'porcoes', 'slug' => 'porcoes', 'icon' => 'fries', 'order' => 2],
            ['id' => 'bebidas', 'slug' => 'bebidas', 'icon' => 'cup', 'order' => 3],
            ['id' => 'sobremesas', 'slug' => 'sobremesas', 'icon' => 'cake', 'order' => 4],
        ];
    }

    private static function addOn(string $id, float $price): array
    {
        return ['id' => $id, 'price' => $price];
    }

    /** Full menu (mirror foodtruck/react src/data/menu.ts). @return list<array<string,mixed>> */
    public static function menu(): array
    {
        $bacon = self::addOn('bacon', 5);
        $cheese = self::addOn('cheese', 4);
        $egg = self::addOn('egg', 3);
        $onion = self::addOn('onion', 3);
        $cheddar = self::addOn('cheddar', 4);
        $jalapeno = self::addOn('jalapeno', 3);
        $sauce = self::addOn('sauce', 2);
        $scoop = self::addOn('scoop', 5);

        return [
            // --- Burgers ---
            ['id' => 1, 'slug' => 'classic-burger', 'category' => 'burgers', 'price' => 26.9, 'image' => self::img('classic'), 'tags' => ['novo'], 'available' => true, 'soldOut' => false, 'addOns' => [$bacon, $cheese, $egg]],
            ['id' => 2, 'slug' => 'cheese-bacon', 'category' => 'burgers', 'price' => 32.5, 'image' => self::img('cheesebacon'), 'tags' => [], 'available' => true, 'soldOut' => false, 'addOns' => [$bacon, $cheddar, $egg]],
            ['id' => 3, 'slug' => 'double-smash', 'category' => 'burgers', 'price' => 38.0, 'image' => self::img('smash'), 'tags' => [], 'available' => true, 'soldOut' => false, 'addOns' => [$bacon, $cheddar, $onion]],
            ['id' => 4, 'slug' => 'spicy-jalapeno', 'category' => 'burgers', 'price' => 34.0, 'image' => self::img('spicy'), 'tags' => ['picante'], 'available' => true, 'soldOut' => false, 'addOns' => [$jalapeno, $cheddar, $bacon]],
            ['id' => 5, 'slug' => 'veggie-burger', 'category' => 'burgers', 'price' => 29.0, 'image' => self::img('veggie'), 'tags' => ['veg'], 'available' => true, 'soldOut' => false, 'addOns' => [$cheese, $onion, $sauce]],
            ['id' => 6, 'slug' => 'bbq-onion', 'category' => 'burgers', 'price' => 35.5, 'image' => self::img('bbq'), 'tags' => [], 'available' => true, 'soldOut' => false, 'addOns' => [$bacon, $onion, $cheddar]],
            ['id' => 7, 'slug' => 'crispy-chicken', 'category' => 'burgers', 'price' => 31.0, 'image' => self::img('chicken'), 'tags' => ['novo'], 'available' => true, 'soldOut' => false, 'addOns' => [$cheese, $jalapeno]],
            ['id' => 8, 'slug' => 'truck-monster', 'category' => 'burgers', 'price' => 44.0, 'image' => self::img('monster'), 'tags' => ['picante'], 'available' => true, 'soldOut' => true, 'addOns' => [$bacon, $cheddar, $egg, $jalapeno]],

            // --- Porções ---
            ['id' => 9, 'slug' => 'batata-frita', 'category' => 'porcoes', 'price' => 18.0, 'image' => self::img('fries'), 'tags' => ['veg'], 'available' => true, 'soldOut' => false, 'addOns' => [$cheddar, $bacon]],
            ['id' => 10, 'slug' => 'batata-cheddar-bacon', 'category' => 'porcoes', 'price' => 26.0, 'image' => self::img('cheddarfries'), 'tags' => [], 'available' => true, 'soldOut' => false, 'addOns' => [$jalapeno]],
            ['id' => 11, 'slug' => 'onion-rings', 'category' => 'porcoes', 'price' => 22.0, 'image' => self::img('onionrings'), 'tags' => ['veg'], 'available' => true, 'soldOut' => false, 'addOns' => [$sauce]],
            ['id' => 12, 'slug' => 'nuggets', 'category' => 'porcoes', 'price' => 24.0, 'image' => self::img('nuggets'), 'tags' => [], 'available' => true, 'soldOut' => false, 'addOns' => [$sauce]],
            ['id' => 13, 'slug' => 'chicken-wings', 'category' => 'porcoes', 'price' => 32.0, 'image' => self::img('wings'), 'tags' => ['picante'], 'available' => true, 'soldOut' => false, 'addOns' => [$sauce, $jalapeno]],
            ['id' => 14, 'slug' => 'mandioca-frita', 'category' => 'porcoes', 'price' => 20.0, 'image' => self::img('mandioca'), 'tags' => ['veg'], 'available' => true, 'soldOut' => false, 'addOns' => [$cheddar]],

            // --- Bebidas ---
            ['id' => 15, 'slug' => 'refrigerante-lata', 'category' => 'bebidas', 'price' => 7.0, 'image' => self::img('refri'), 'tags' => [], 'available' => true, 'soldOut' => false, 'addOns' => []],
            ['id' => 16, 'slug' => 'suco-natural', 'category' => 'bebidas', 'price' => 12.0, 'image' => self::img('suco'), 'tags' => ['veg'], 'available' => true, 'soldOut' => false, 'addOns' => []],
            ['id' => 17, 'slug' => 'milkshake-chocolate', 'category' => 'bebidas', 'price' => 18.0, 'image' => self::img('milkshake'), 'tags' => ['novo'], 'available' => true, 'soldOut' => false, 'addOns' => [$scoop]],
            ['id' => 18, 'slug' => 'cerveja-artesanal', 'category' => 'bebidas', 'price' => 16.0, 'image' => self::img('cerveja'), 'tags' => [], 'available' => true, 'soldOut' => false, 'addOns' => []],
            ['id' => 19, 'slug' => 'agua-mineral', 'category' => 'bebidas', 'price' => 5.0, 'image' => self::img('agua'), 'tags' => [], 'available' => true, 'soldOut' => false, 'addOns' => []],
            ['id' => 20, 'slug' => 'limonada-suica', 'category' => 'bebidas', 'price' => 13.0, 'image' => self::img('limonada'), 'tags' => ['veg'], 'available' => true, 'soldOut' => false, 'addOns' => []],

            // --- Sobremesas ---
            ['id' => 21, 'slug' => 'brownie-sorvete', 'category' => 'sobremesas', 'price' => 19.0, 'image' => self::img('brownie'), 'tags' => ['veg', 'novo'], 'available' => true, 'soldOut' => false, 'addOns' => [$scoop]],
            ['id' => 22, 'slug' => 'churros', 'category' => 'sobremesas', 'price' => 15.0, 'image' => self::img('churros'), 'tags' => ['veg'], 'available' => true, 'soldOut' => false, 'addOns' => [$sauce]],
            ['id' => 23, 'slug' => 'petit-gateau', 'category' => 'sobremesas', 'price' => 22.0, 'image' => self::img('gateau'), 'tags' => ['veg'], 'available' => true, 'soldOut' => false, 'addOns' => [$scoop]],
            ['id' => 24, 'slug' => 'milk-cookie', 'category' => 'sobremesas', 'price' => 14.0, 'image' => self::img('cookie'), 'tags' => ['veg'], 'available' => true, 'soldOut' => false, 'addOns' => []],
        ];
    }

    public static function getItem(string $slug): ?array
    {
        foreach (self::menu() as $i) {
            if ($i['slug'] === $slug) {
                return $i;
            }
        }
        return null;
    }

    /** Ordered queue flow. advanceOrderStatus walks this array. */
    public const ORDER_FLOW = ['recebido', 'preparando', 'pronto', 'entregue'];

    /** Per-status icon + color (mirror STATUS_META). @return array<string,array<string,string>> */
    public static function statusMeta(): array
    {
        return [
            'recebido' => ['icon' => 'inbox', 'color' => '#0ba5ec'],
            'preparando' => ['icon' => 'flame', 'color' => '#f79009'],
            'pronto' => ['icon' => 'bell', 'color' => '#12b76a'],
            'entregue' => ['icon' => 'check', 'color' => '#475467'],
        ];
    }

    private static function minsAgo(int $m): string
    {
        $d = new \DateTime();
        $d->modify("-{$m} minutes");
        return $d->format('Y-m-d\TH:i:s.000\Z');
    }

    private static function line(int $itemId, string $nameKey, int $qty, float $unitPrice, array $addOns = [], string $note = ''): array
    {
        return ['itemId' => $itemId, 'nameKey' => $nameKey, 'qty' => $qty, 'unitPrice' => $unitPrice, 'addOns' => $addOns, 'note' => $note];
    }

    /** Seeded orders (mirror foodtruck/react src/data/orders.ts). @return list<array<string,mixed>> */
    public static function orders(): array
    {
        return [
            ['code' => 'FD-128', 'senha' => 42, 'type' => 'balcao', 'status' => 'preparando', 'customer' => 'Marina', 'createdAt' => self::minsAgo(4), 'etaMinutes' => 12, 'total' => 67.8,
                'lines' => [self::line(1, 'classic-burger', 1, 31.9, ['bacon'], 'sem cebola'), self::line(9, 'batata-frita', 1, 18), self::line(15, 'refrigerante-lata', 2, 7)]],
            ['code' => 'FD-129', 'senha' => 43, 'type' => 'retirada', 'status' => 'recebido', 'customer' => 'Carlos', 'createdAt' => self::minsAgo(2), 'etaMinutes' => 15, 'total' => 56.5,
                'lines' => [self::line(2, 'cheese-bacon', 1, 36.5, ['bacon']), self::line(11, 'onion-rings', 1, 22)]],
            ['code' => 'FD-130', 'senha' => 44, 'type' => 'balcao', 'status' => 'recebido', 'customer' => 'Ana', 'createdAt' => self::minsAgo(1), 'etaMinutes' => 18, 'total' => 44,
                'lines' => [self::line(4, 'spicy-jalapeno', 1, 38, ['cheddar'], 'bem picante'), self::line(19, 'agua-mineral', 1, 5)]],
            ['code' => 'FD-131', 'senha' => 41, 'type' => 'balcao', 'status' => 'pronto', 'customer' => 'Roberto', 'createdAt' => self::minsAgo(9), 'etaMinutes' => 10, 'total' => 51,
                'lines' => [self::line(3, 'double-smash', 1, 38), self::line(16, 'suco-natural', 1, 12)]],
            ['code' => 'FD-132', 'senha' => 40, 'type' => 'retirada', 'status' => 'pronto', 'customer' => 'Juliana', 'createdAt' => self::minsAgo(11), 'etaMinutes' => 10, 'total' => 37,
                'lines' => [self::line(5, 'veggie-burger', 1, 29), self::line(22, 'churros', 1, 15)]],
            ['code' => 'FD-133', 'senha' => 39, 'type' => 'balcao', 'status' => 'entregue', 'customer' => 'Felipe', 'createdAt' => self::minsAgo(22), 'etaMinutes' => 12, 'total' => 73,
                'lines' => [self::line(6, 'bbq-onion', 1, 35.5, ['bacon']), self::line(10, 'batata-cheddar-bacon', 1, 26), self::line(15, 'refrigerante-lata', 1, 7)]],
            ['code' => 'FD-134', 'senha' => 38, 'type' => 'retirada', 'status' => 'entregue', 'customer' => 'Beatriz', 'createdAt' => self::minsAgo(28), 'etaMinutes' => 12, 'total' => 40,
                'lines' => [self::line(7, 'crispy-chicken', 1, 31), self::line(16, 'suco-natural', 1, 12)]],
            ['code' => 'FD-135', 'senha' => 37, 'type' => 'balcao', 'status' => 'entregue', 'customer' => 'Diego', 'createdAt' => self::minsAgo(34), 'etaMinutes' => 14, 'total' => 62,
                'lines' => [self::line(13, 'chicken-wings', 1, 32, ['sauce']), self::line(18, 'cerveja-artesanal', 1, 16), self::line(24, 'milk-cookie', 1, 14)]],
            ['code' => 'FD-136', 'senha' => 36, 'type' => 'balcao', 'status' => 'entregue', 'customer' => 'Patrícia', 'createdAt' => self::minsAgo(41), 'etaMinutes' => 11, 'total' => 48,
                'lines' => [self::line(1, 'classic-burger', 1, 26.9), self::line(17, 'milkshake-chocolate', 1, 18)]],
            ['code' => 'FD-137', 'senha' => 35, 'type' => 'retirada', 'status' => 'entregue', 'customer' => 'Rafael', 'createdAt' => self::minsAgo(47), 'etaMinutes' => 13, 'total' => 58,
                'lines' => [self::line(2, 'cheese-bacon', 1, 32.5, ['cheddar']), self::line(9, 'batata-frita', 1, 18)]],
            ['code' => 'FD-138', 'senha' => 34, 'type' => 'balcao', 'status' => 'entregue', 'customer' => 'Camila', 'createdAt' => self::minsAgo(53), 'etaMinutes' => 12, 'total' => 35,
                'lines' => [self::line(5, 'veggie-burger', 1, 29), self::line(19, 'agua-mineral', 1, 5)]],
            ['code' => 'FD-139', 'senha' => 33, 'type' => 'balcao', 'status' => 'entregue', 'customer' => 'Lucas', 'createdAt' => self::minsAgo(58), 'etaMinutes' => 14, 'total' => 70,
                'lines' => [self::line(3, 'double-smash', 1, 38, ['bacon']), self::line(13, 'chicken-wings', 1, 32)]],
            ['code' => 'FD-140', 'senha' => 32, 'type' => 'retirada', 'status' => 'entregue', 'customer' => 'Sofia', 'createdAt' => self::minsAgo(64), 'etaMinutes' => 12, 'total' => 41,
                'lines' => [self::line(7, 'crispy-chicken', 1, 31), self::line(24, 'milk-cookie', 1, 14)]],
            ['code' => 'FD-141', 'senha' => 31, 'type' => 'balcao', 'status' => 'entregue', 'customer' => 'Gustavo', 'createdAt' => self::minsAgo(70), 'etaMinutes' => 13, 'total' => 66,
                'lines' => [self::line(6, 'bbq-onion', 1, 35.5), self::line(10, 'batata-cheddar-bacon', 1, 26)]],
            ['code' => 'FD-142', 'senha' => 30, 'type' => 'balcao', 'status' => 'entregue', 'customer' => 'Larissa', 'createdAt' => self::minsAgo(76), 'etaMinutes' => 11, 'total' => 38,
                'lines' => [self::line(4, 'spicy-jalapeno', 1, 34), self::line(19, 'agua-mineral', 1, 5)]],
            ['code' => 'FD-143', 'senha' => 29, 'type' => 'retirada', 'status' => 'entregue', 'customer' => 'Thiago', 'createdAt' => self::minsAgo(82), 'etaMinutes' => 12, 'total' => 53,
                'lines' => [self::line(2, 'cheese-bacon', 1, 32.5), self::line(11, 'onion-rings', 1, 22)]],
            ['code' => 'FD-144', 'senha' => 28, 'type' => 'balcao', 'status' => 'entregue', 'customer' => 'Isabela', 'createdAt' => self::minsAgo(88), 'etaMinutes' => 14, 'total' => 49,
                'lines' => [self::line(1, 'classic-burger', 1, 31.9, ['bacon']), self::line(17, 'milkshake-chocolate', 1, 18)]],
            ['code' => 'FD-145', 'senha' => 27, 'type' => 'balcao', 'status' => 'entregue', 'customer' => 'Pedro', 'createdAt' => self::minsAgo(95), 'etaMinutes' => 13, 'total' => 60,
                'lines' => [self::line(3, 'double-smash', 1, 38), self::line(16, 'suco-natural', 1, 12), self::line(24, 'milk-cookie', 1, 14)]],
            ['code' => 'FD-146', 'senha' => 26, 'type' => 'retirada', 'status' => 'entregue', 'customer' => 'Helena', 'createdAt' => self::minsAgo(102), 'etaMinutes' => 12, 'total' => 44,
                'lines' => [self::line(7, 'crispy-chicken', 1, 31), self::line(18, 'cerveja-artesanal', 1, 16)]],
            ['code' => 'FD-147', 'senha' => 25, 'type' => 'balcao', 'status' => 'entregue', 'customer' => 'Bruno', 'createdAt' => self::minsAgo(110), 'etaMinutes' => 11, 'total' => 33,
                'lines' => [self::line(9, 'batata-frita', 1, 18, ['cheddar']), self::line(20, 'limonada-suica', 1, 13)]],
            ['code' => 'FD-148', 'senha' => 24, 'type' => 'balcao', 'status' => 'entregue', 'customer' => 'Manuela', 'createdAt' => self::minsAgo(118), 'etaMinutes' => 12, 'total' => 57,
                'lines' => [self::line(6, 'bbq-onion', 1, 35.5), self::line(22, 'churros', 1, 15)]],
            ['code' => 'FD-149', 'senha' => 23, 'type' => 'retirada', 'status' => 'entregue', 'customer' => 'André', 'createdAt' => self::minsAgo(126), 'etaMinutes' => 13, 'total' => 50,
                'lines' => [self::line(4, 'spicy-jalapeno', 1, 34, ['cheddar']), self::line(15, 'refrigerante-lata', 2, 7)]],
            ['code' => 'FD-150', 'senha' => 22, 'type' => 'balcao', 'status' => 'entregue', 'customer' => 'Vitória', 'createdAt' => self::minsAgo(134), 'etaMinutes' => 12, 'total' => 41,
                'lines' => [self::line(5, 'veggie-burger', 1, 29), self::line(21, 'brownie-sorvete', 1, 19)]],
            ['code' => 'FD-151', 'senha' => 21, 'type' => 'balcao', 'status' => 'entregue', 'customer' => 'Eduardo', 'createdAt' => self::minsAgo(142), 'etaMinutes' => 14, 'total' => 64,
                'lines' => [self::line(2, 'cheese-bacon', 1, 32.5, ['cheddar', 'egg']), self::line(13, 'chicken-wings', 1, 32)]],
        ];
    }

    public static function getOrder(string $code): ?array
    {
        foreach (self::orders() as $o) {
            if ($o['code'] === $code) {
                return $o;
            }
        }
        return null;
    }

    /** Truck schedule — where the truck parks this week. @return list<array<string,mixed>> */
    public static function stops(): array
    {
        return [
            ['id' => 1, 'day' => 'seg', 'place' => 'Parque Ibirapuera', 'area' => 'Moema, SP', 'from' => '11:00', 'to' => '15:00', 'mapLabel' => 'Av. Pedro Álvares Cabral, s/n'],
            ['id' => 2, 'day' => 'ter', 'place' => 'Faria Lima', 'area' => 'Itaim Bibi, SP', 'from' => '11:30', 'to' => '15:00', 'mapLabel' => 'Av. Brigadeiro Faria Lima, 2000'],
            ['id' => 3, 'day' => 'qua', 'place' => 'Vila Madalena', 'area' => 'Pinheiros, SP', 'from' => '18:00', 'to' => '23:00', 'mapLabel' => 'Rua Aspicuelta, 500'],
            ['id' => 4, 'day' => 'qui', 'place' => 'Largo da Batata', 'area' => 'Pinheiros, SP', 'from' => '18:00', 'to' => '23:00', 'mapLabel' => 'Praça dos Omaguás'],
            ['id' => 5, 'day' => 'sex', 'place' => 'Parque Villa-Lobos', 'area' => 'Alto de Pinheiros, SP', 'from' => '17:00', 'to' => '23:00', 'mapLabel' => 'Av. Prof. Fonseca Rodrigues, 2001'],
            ['id' => 6, 'day' => 'sab', 'place' => 'Feira da Benedito', 'area' => 'Vila Mariana, SP', 'from' => '12:00', 'to' => '22:00', 'mapLabel' => 'Rua Benedito Calixto'],
            ['id' => 7, 'day' => 'dom', 'place' => 'Praça Pôr do Sol', 'area' => 'Alto de Pinheiros, SP', 'from' => '15:00', 'to' => '20:00', 'mapLabel' => 'Praça Cel. Custódio Fernandes Pinheiro'],
        ];
    }

    // ── Dashboard series (mirror HOUR_SERIES / TOP_ITEMS) ─────────────────────

    /** @return array<string,mixed> */
    public static function hourSeries(): array
    {
        return [
            'hours' => ['11h', '12h', '13h', '14h', '15h', '18h', '19h', '20h', '21h', '22h'],
            'sales' => [180, 640, 920, 510, 240, 380, 880, 1240, 1060, 620],
            'orders' => [4, 14, 21, 11, 6, 8, 19, 27, 23, 13],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function topItems(): array
    {
        return [
            ['itemId' => 1, 'nameKey' => 'classic-burger', 'sold' => 84, 'revenue' => 2259],
            ['itemId' => 3, 'nameKey' => 'double-smash', 'sold' => 71, 'revenue' => 2698],
            ['itemId' => 9, 'nameKey' => 'batata-frita', 'sold' => 96, 'revenue' => 1728],
            ['itemId' => 2, 'nameKey' => 'cheese-bacon', 'sold' => 58, 'revenue' => 1885],
            ['itemId' => 17, 'nameKey' => 'milkshake-chocolate', 'sold' => 47, 'revenue' => 846],
        ];
    }
}
