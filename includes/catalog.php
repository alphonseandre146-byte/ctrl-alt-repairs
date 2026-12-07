<?php
$services = [
 ["💻","Computer Repairs","Troubleshooting and repair support for desktop and laptop computers.",50],
 ["⚙️","Hardware Upgrades","Guidance with memory, storage and other compatible hardware upgrades.",120],
 ["📦","Software Installation","Help installing and configuring operating systems and applications.",60],
 ["🛡️","Virus Removal","Assistance checking for and removing unwanted or harmful software.",75],
 ["🌐","Network Support","Help with common Wi-Fi, internet and local network connection issues.",65],
 ["🔧","Computer Maintenance","Routine checks and maintenance to help keep devices running well.",80]
];

$prices = array_column($services, 3, 1);
$paymentMethods = ["Pay after repair", "Cash on collection", "Card payment (demo)"];
