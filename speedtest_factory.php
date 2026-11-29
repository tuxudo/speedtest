<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Speedtest_model::class, function (Faker\Generator $faker) {
    // Synthetic throughput ranges (~50–800 Mbps down / ~15–100 Mbps up as bytes/sec)
    $dl = $faker->numberBetween(50000000, 800000000);
    $ul = $faker->numberBetween(15000000, 100000000);
    $start = $faker->dateTimeBetween('-14 days')->format('U');
    $duration = $faker->numberBetween(8, 20);

    // Rough city centers with ±0.05° jitter (demo geo only)
    $geo = $faker->randomElement([
        ['GB', 51.5, -0.12],
        ['IE', 53.35, -6.26],
        ['NL', 52.37, 4.90],
        ['DE', 52.52, 13.40],
        ['US', 40.71, -74.01],
        ['US', 37.77, -122.42],
    ]);
    $lat = round($geo[1] + $faker->randomFloat(4, -0.05, 0.05), 4);
    $lon = round($geo[2] + $faker->randomFloat(4, -0.05, 0.05), 4);

    return [
        'base_rtt' => $faker->numberBetween(8, 40),
        'country' => $geo[0],
        'dhcp_domain_name' => '',
        'dhcp_domain_name_servers' => '192.168.0.1',
        'dhcp_routers' => '192.168.0.1',
        'dhcp_subnet_mask' => '255.255.255.0',
        'dl_flows' => $faker->numberBetween(4, 16),
        'dl_responsiveness' => $faker->numberBetween(200, 2000),
        'dl_bytes_transferred' => $dl * $duration,
        'dl_throughput' => $dl,
        'end_time' => $start + $duration,
        'external_ip' => $faker->localIpv4(),
        'external_ip_isp' => $faker->randomElement(['Example ISP', 'Demo Broadband', 'Sample Fibre', 'TestNet Communications']),
        'interface_name' => 'en0',
        'ipv4dns' => '1.1.1.1',
        'ipv4ip' => '192.168.0.' . $faker->numberBetween(2, 250),
        'ipv4mask' => '255.255.255.0',
        'ipv4router' => '192.168.0.1',
        'ipv6ip' => '',
        'ipv6mask' => '',
        'isp' => $faker->randomElement(['Example ISP', 'Demo Broadband', 'Sample Fibre', 'TestNet Communications']),
        'isp_rating' => '',
        'iteration' => '1',
        'lat' => (string) $lat,
        'lon' => (string) $lon,
        'latest' => 1,
        'start_time' => $start,
        'test_endpoint' => 'netquality.apple.com',
        'ul_flows' => $faker->numberBetween(4, 12),
        'ul_responsiveness' => $faker->numberBetween(200, 1500),
        'ul_bytes_transferred' => $ul * $duration,
        'ul_throughput' => $ul,
    ];
});
