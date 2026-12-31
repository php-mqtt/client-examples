<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../shared/config.php';

use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\Examples\Shared\SimpleLogger;
use PhpMqtt\Client\Exceptions\MqttClientException;
use PhpMqtt\Client\Mqtt3Client;
use PhpMqtt\Client\QualityOfService;
use Psr\Log\LogLevel;

// Create an instance of a PSR-3 compliant logger. For this example, we will also use the logger to log exceptions.
$logger = new SimpleLogger(LogLevel::INFO);

try {
    // Create a new instance of an MQTT client and configure it to use the shared broker host and port.
    // This client will use a WebSockets transport to communicate with the broker.
    $client = Mqtt3Client::createWithWebSockets(
        host: MQTT_BROKER_HOST,
        port: MQTT_BROKER_WSS_PORT,
        clientId: 'wss-publisher',
        logger: $logger,
        path: MQTT_BROKER_WS_PATH,
    );

    // Create and configure the connection settings as required.
    $connectionSettings = (new ConnectionSettings)
        ->setUseTls(true)
        ->setTlsSelfSignedAllowed(true) // Allow self-signed certificates. Discouraged for production use.
        ->setTlsVerifyPeer(false);      // Do not require the self-signed certificate to match the host. Discouraged.

    // Connect to the broker with the configured connection settings and with a clean session.
    $client->connect($connectionSettings, true);
    
    // Publish the message 'Hello world!' on the topic 'foo/bar/baz' using QoS 0.
    $client->publish(topic: 'foo/bar/baz', message: 'hello over websocket', qualityOfService: QualityOfService::AT_MOST_ONCE);

    // Gracefully terminate the connection to the broker.
    $client->disconnect();
} catch (MqttClientException $e) {
    // MqttClientException is the base exception of all exceptions in the library. Catching it will catch all MQTT related exceptions.
    $logger->error('Publishing a message over WebSockets failed. An exception occurred.', ['exception' => $e]);
}
