<?php

// Initial experience entries in page order, loaded by ExperienceSeeder. `body` may use the tags allowed in Html::clean().
return [
    [
        'title' => 'Research Assistant',
        'organization' => 'CENTER FOR ROBUST SPEECH SYSTEMS',
        'organization_url' => 'https://crss.utdallas.edu/',
        'period' => 'August 2018-Present',
        'body' => '<ul><li>Supervise production of 30 CCi-Mobile research platforms, to be shipped to other research labs.</li><li>Make advancements to the existing Verilog code on the <a href="https://www.utdallas.edu/~hussnain.ali/CCIMobile.html">CCi-Mobile Platform</a> for testing cochlear implants.</li><li>Work towards a better and compact revision of the CCi-Mobile platform allowing more than one algorithms existing on the FPGA, with capabilities to switch between the strategies.</li><li>Incorporate latest robust technology along with wireless networking strategies for non-clinical trials</li></ul>',
        'skills' => 'VHDL, Verilog, C, MATLAB, EAGLE, Testing and Documentation, Product Management',
        'image' => '/images/CRSS-UTD.jpg',
    ],
    [
        'title' => 'Embedded System Control Engineer (Intern)',
        'organization' => 'LOCOMOTOR SYSTEM CONTROL LABORATORY',
        'organization_url' => 'http://www.utdallas.edu/~rdg130030/locolab/index.html',
        'period' => 'May 2018-August 2018',
        'body' => '<p><strong>Supervisor:</strong> <a href="http://www.utdallas.edu/~rdg130030/index.html">Dr. Robert Gregg</a></p><ul><li>Program electrical system with controlled feedback loop for Prosthetic legs and Exo-Skeletons.</li><li>Interface sensors, CAN transeiver with myRIO and the TI LaunchPad C2000 using LabVIEW and CCS.</li><li>Design actuator system for precise control of the Elmo Twitter Motors using Bluetooth, SPI and I2C.</li><li>Design custom-made PCB for integration of sensors and motor drivers with the microcontroller</li></ul>',
        'skills' => 'Automotive Networks, C and Java GUI programming, Wireless and wired interfacing of circuits, KiCAD, Soldering, Debugging using JTAG',
        'image' => '/images/UTDleg_full.jpg',
    ],
    [
        'title' => 'Intern-Engineering Design & Implementation',
        'organization' => 'TECH EDVENTURES',
        'organization_url' => 'http://www.techedventures.com/',
        'period' => 'May 2017-April-2018',
        'body' => '<ul><li>Implement Pilot Drone Design</li><li>Embedded Controller Hardware Design and Robotic Car Design using Arduino</li><li>C++ and Verilog on OEM boards and Genuine MKR1000</li><li>Ensuring prevention of Technical issues, Testing machines and measurement systems</li></ul>',
        'skills' => 'Circuit Design, ARM Cortex Micro-controllers, Wearable devices, Python and C++',
        'image' => '/images/teched.jpg',
    ],
    [
        'title' => 'Hardware Design Intern',
        'organization' => 'VARDHAMAN EDUTECH PVT LTD.',
        'organization_url' => 'https://www.indiamart.com/vardhman-edutech/aboutus.html',
        'period' => 'May 2015-July 2016',
        'body' => '<ul><li>Verilog/ VHDL coding for Power-Optimization of Digital Circuits and Performance optimization of Analog circuits.</li><li>Research mechanisms to reduce Power Dissipation at transistor level</li><li>Burn on FPGA kit and compare Dynamic Power utilization</li><li>Testing, Debugging, Troubleshooting and Documentation of RTL designs</li></ul>',
        'skills' => 'Power Optimization techniques, VHDL, Cadence, Synopsys, FPGA/CPLD implementation',
        'image' => '/images/vardhman.jpg',
    ],
];
