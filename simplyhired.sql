-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 22, 2024 at 09:58 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `simplyhired`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `pwd` varchar(10) NOT NULL,
  `cpwd` varchar(10) NOT NULL,
  `cno` varchar(10) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `name`, `email`, `pwd`, `cpwd`, `cno`, `image`) VALUES
(1, 'admin', 'admin@gmail.com', '123456', '123456', '8238319784', 'admin.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `company`
--

CREATE TABLE `company` (
  `c_id` int(20) NOT NULL,
  `c_nm` varchar(50) NOT NULL,
  `c_img` varchar(255) NOT NULL,
  `c_website` varchar(90) NOT NULL,
  `c_profile` text NOT NULL,
  `job_role` varchar(150) NOT NULL,
  `job_location` varchar(20) NOT NULL,
  `package` varchar(100) NOT NULL,
  `training` varchar(30) NOT NULL,
  `join_date` varchar(100) NOT NULL,
  `stipend` varchar(100) NOT NULL,
  `bond` varchar(255) NOT NULL,
  `edu_quali` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`c_id`, `c_nm`, `c_img`, `c_website`, `c_profile`, `job_role`, `job_location`, `package`, `training`, `join_date`, `stipend`, `bond`, `edu_quali`) VALUES
(1, 'Simform Solution Pvt. Ltd.', 'simform.jpg\r\n', 'https://www.simform.com', 'Simform’s culture has been the backbone of our rapid growth. Our focus on adoptinglatest technologies and software development best practices has led to happier, moreproductive teams and ensures greater professional development opportunities. Weensure work-life balance for our employees through policies like flexible timing,overtime pay, work from home option (even before/after Covid19 pandemic), healthinsurance, etc. and facilities like fully featured GameZone and cafeteria servinghomely lunch. Simform also emphasises on maintaining healthy and thriving workculture by ensuring everyone is equal and having total openness.', 'Backend, Android, Blockchain, Designer (UI/UX)', 'Ahmedabad', 'Rs. 4.80 LPA', '6 months', 'Immediate', 'Not mentioned', '15 months including training period', 'BE(CE/IT)'),
(2, 'Yudiz Solutions Pvt. Ltd.', 'yudiz.jpg\r\n', 'https://www.yudiz.com', 'Yudiz Solutions Pvt Ltd are leading High-Quality Game Application development, Trending technology\r\ndevelopment along with Mobile and Web application development. We Provide IT Services, Consulting, And\r\nBusiness Solutions. We are an ISO-9001:2015 certified company. Yudiz Solutions has been set up in the year\r\n2009 and since then has been registering remarkable growth through its efforts in serving its clients from across\r\nthe globe. ', 'Blockchain Developer, Backend Developer,Andoroid Developer', 'Ahmedabad', 'Rs. 3.8 LPA', '6 months', 'Sept,2024', 'Not mentioned', '12 months including training period', 'B.Tech (CE/IT) & MCA'),
(3, 'Synoverge Technologies Pvt. Ltd.', 'synoverge.jpg\r\n', 'https://www.synoverge.com', 'Synoverge is a global Digital Transformation & Platform Engineering services company working as a strategic partner with organizations globally, across industry verticals. We facilitate business transformation through technology adoption. Our innovative S3+ service delivery framework provides tomorrow’s solutions to our clients with faster turn around and higher predictability. At Synoverge, we believe in co-creating and energizing ideas through mutual synergies.', 'Software Engineer,Java Developer,Design(UI/UX),PHP Developer\r\n', 'Ahmedabad', 'Rs. 3.8 LPA', '6 months', 'July,2024', 'Not mentioned', '15 months\r\n', 'MCA'),
(4, 'Tatvasoft', 'tatvasoft.jpg', 'www.tatvasoft.com', 'TatvaSoft is a CMMI Level 3 and Microsoft Gold Certified Software Development Company, with the\r\noffices in US, Canada, UK, Australia, and Development Centre in India. TatvaSoft has a rich and varied\r\nexperience of 17+ years in the IT industry. It offers custom software development and consulting services on\r\ndiverse technology platforms, like Microsoft .NET, SharePoint, BizTalk, Java, PHP, Open Source, Big Data,\r\nBI, and Mobile. TatvaSoft serves clientele across multiple industries globally with a workforce of 700+ IT\r\nprofessionals. ', 'Java Developer', 'Ahmedabad', 'Rs. 3.5 LPA', '6 months', 'Will be declared ', 'Rs. 10000 PM', 'Not Mentioned\r\n', 'B.Tech (CE/IT) & MCA'),
(5, 'Rapidops', 'rapidops.jpg\r\n', 'https://www.rapidops.com', 'Rapidops Inc. is one of the fastest growing digital product and software companies in\r\nthe US (Inc. 5000) and India. At Rapidops, we empower people to thrive in their lives\r\nand work using technology. We partner with the top global brands of all sizes and\r\nshapes to transform their businesses and industries with our advanced digital\r\nproducts,software and services. Our products touch millions of lives daily, solve tough\r\nbusiness problems, and create outstanding opportunities for our clients. And there is\r\na lot more to build and transform.\r\n', 'Software Engineer, PHP Developer\r\n\r\n\r\n', 'Ahmedabad', 'Rs. 5.80 LPA', '6 months', 'Immediate', 'Rs. 10000 PM', 'Not Mentioned', 'BE (IT/CE)\r\n'),
(6, 'Shaligram Infotech', 'shaligram.jpg', 'www.shaligraminfotech.com', 'Shaligram Infotech is a leading software development company that has been serving a global clientele since 2015. It is an ISO 9001:2015 certified company with a strength of 200+ IT experts. Over the years, we have helped businesses in their effective digital transformation journeys by delivering top-notch digital solutions.  We offer custom website development, web & mobile application development, Microsoft D365 services, and digital marketing services. We have dedicated teams of experts who have proficiency in different technologies & services like Microsoft Dynamics 365 CRM, Microsoft Dynamics Business Central, .NET, Android, iOS, Flutter, React Native, WordPress, Angular, Node, Web Design, and SEO.', 'software Developer,Designer(UI/UX)', 'Ahmedabad', 'Rs. 3.5 LPA', '6 months', 'Immediate', 'Not mentioned', '17 months including training peroid', 'BE(CE/IT),MCA'),
(7, 'Intuz Solution Pvt. Ltd.', 'intuz.jpg', 'https://www.intuz.com', 'Intuz is an industry-leading technology solutions provider, established in 2008. We have been the innovation development partner for pioneering startups & SMEs since then. With world-class technical supervision, robust infrastructure, and a growing team of experts in prominent tech, strategic, and operations management, we are serving clients across the globe with mobile app development, enterprise mobility, cloud & app marketing services. Having the mission of achieving growth by inventing incredible values for clients, Intuz focuses on next-gen, innovative, feature-rich, and digital solutions, securely built on emerging technologies. We are passionately bringing excellence, both in form of our products & services.', 'Software Engineer, PHP Developer ', 'Ahmedabad', 'Rs. 3.9 LPA', '6 months', 'Immediate', 'Rs. 20000 PM', '1 year', 'BE/ BTech / MCA'),
(8, 'TSS Consultancy Pvt Ltd', 'tss.jpg', 'www.trackwizz.com', 'TSS is a fast-growing company incorporated in 2008\r\nTSS is a solution provider for the financial industry, with clients in India, South Africa\r\nand USA\r\nTSS is also known for creating effective products which help in getting complete\r\ncontrol of the back office and middle office related functions. Our clients are typically\r\nbanks, stockbrokers, stock exchanges and hedge funds.\r\n', 'Software Engineer', 'Rajkot', 'Rs. 3.50 – Rs. 5.50 LPA', '6 months', 'Sept, 2024', 'Not mentioned', 'Not Mentioned', 'BE (IT/CE)'),
(9, 'Radix Web', 'radixweb.jpg', 'https://radixweb.com/', 'Founded in 2000, Radixweb is a leading software development company serving over\r\n2900 clients in 25 countries. Join us to work on challenging projects, standardized\r\nprocesses, and fun work culture.\r\nKey focus towards mid-to-large scale global enterprises, offering services and\r\nsolutions related to Application Development, Digital Transformation, Cloud Services,\r\nEnterprise Mobility, and much more.\r\nOpportunity to work in leading field of Information Technology and engaging with Csuite decision makers.\r\n', 'Andriod Developer, PHP developer\r\n', 'Ahmedabad', 'Rs. 2.64 – Rs. 4.50 LPA', '6 months', 'Immediate', 'Not mentioned', '2 year after training period', 'BE (IT/CE), MCA'),
(10, 'IBM Software Labs', 'ibm.jpg', 'https://ibm.com\r\n', 'We live in a moment of remarkable change and opportunity. The convergence of two\r\npowerful forces—the need for profound business innovation and hybrid cloud\r\narchitecture—leads us to a strategy that is simple and clear and consistent with IBM’s\r\nmission: to lead the adoption of hybrid cloud and AI, and to work with clients and\r\npartners to fully exploit it. As the largest technology employer in the world, IBM is a\r\nleader in this global transformation and just the place to continue your career.', 'Blockchain Developer', 'Ahmedabad', 'Rs. 7.25 LPA', '6 months', 'Aug, 2024', 'Rs. 30000 PM', 'Not Mentioned', 'BE (IT/CE) – 7.0 CGPA (No active backlogs)'),
(11, 'Zuru Tech India Pvt. Ltd. ', 'zuru.jpeg', 'zuru.com', 'ZURU Tech India Private Limited is a part of the ZURU group. ZURU has a presence across 3 verticals. 1. ZURU Toys • ZURU Toys is the world’s 6th largest toy manufacturing company that manufactures and markets innovative toys. It started in 2006 and within 15 years we have become the world&#39;s 6th largest toy company. 2. ZURU Edge • ZURU Edge is our FMCG company involved in products like diapers, baby food, pet food, skincare, and healthcare products. 3. ZURU Tech • ZURU Tech is a product-based company developing next-generation BIM software for designing houses and buildings. • The product aims to design and create houses in the application. In layman’s terms, consumers will be able to design their houses in the software • We are also developing our own construction system to disrupt the construction industry. • You could customize the house or pick up ready templates in the software. When you click on the buy option, the house will be delivered to the site in the format of walls and can be assembled at the site. • We have 2 offices in India – Ahmedabad, and Kolkata. We have 2 offices in Italy – Modena, and Milan. We have offices in Shenzhen, China, and Auckland, New Zealand. Our Ahmedabad team is into software development and the Kolkata team works on the structural engineering part.', 'Software Engineer', 'Ahmedabad', 'Rs. 4.20 LPA', '6 Months', 'Not Mentioned', 'Same as salary (i.e.', '2 years including training', 'BE (IT/CE), MCA (CGPA > 6.5)'),
(12, 'Infinnium', 'infinnium.jpeg', 'infinnium.com', 'Infinnium InfoTech LLP is a U.S based MNC located in Ahmedabad', 'Design(UI/UX), Java Developer', 'Ahmedabad', 'Rs. 3.00 – Rs. 3.60 LPA', '4 Months', 'January, 2023 ', 'Rs. 7000 PM + Lunch', 'No Bond', 'BE (IT/CE), MCA'),
(13, 'Seaflux Technologies Pvt Ltd', 'seaflux.jpeg', 'www.seaflux.tech', 'Seaflux is an alliance of software architects, designers, developers, testers and implementers. Seaflux, a global technology company, helps enterprises in building their visionary products and solutions. We claim that we are one stop solution when it comes to enterprise digital needs. We are committed to deliver a solution in very advanced technology areas like AI/ML, Blockchain, Cloud Computing, DevOps, Data Science, IoT and Enterprise mobility.', 'Java Developer, Design(UI/UX)', 'Ahmedabad', 'Rs. 3.25 – Rs. 3.50 LPA', '6 Months', 'January, 2024', 'Rs. 6000 PM', '2 years after training – (4 times of salary)', 'BE (IT/CE/EC), MCA');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `con_id` int(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `subject` varchar(50) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`con_id`, `name`, `email`, `subject`, `message`) VALUES
(1, 'Richa', 'richaj058.rj@gmail.com', 'About Company', 'If you require any additional information or would you like to schedule an interview?\r\n'),
(2, 'Richa', 'richaj058.rj@gmail.com', 'About Company', 'If you require any additional information or would you like to schedule an interview?');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `f_id` int(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `feedback` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`f_id`, `name`, `email`, `feedback`) VALUES
(1, 'Richa', 'richaj058.rj@gmail.com', 'The company culture at Simform Solution Pvt. Ltd. is inclusive and supportive, making it a great place to work.');

-- --------------------------------------------------------

--
-- Table structure for table `job_applied`
--

CREATE TABLE `job_applied` (
  `applied_id` int(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `cno` int(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `image` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(20) NOT NULL,
  `state` varchar(20) NOT NULL,
  `country` varchar(20) NOT NULL,
  `c_nm` varchar(50) NOT NULL,
  `job_role` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_applied`
--

INSERT INTO `job_applied` (`applied_id`, `name`, `gender`, `cno`, `email`, `image`, `address`, `city`, `state`, `country`, `c_nm`, `job_role`) VALUES
(1, 'Richa', 'female', 2147483647, 'richaj058.rj@gmail.com', 'richa.jpg', 'Maruti Nagar,Jetpur Road,', 'Gondal', 'Gujarat', 'India', 'Yudiz Solutions Pvt. Ltd.', 'Android Developer');

-- --------------------------------------------------------

--
-- Table structure for table `job_role`
--

CREATE TABLE `job_role` (
  `job_id` int(20) NOT NULL,
  `c_id` int(20) NOT NULL,
  `job_role` varchar(150) NOT NULL,
  `c_nm` varchar(50) NOT NULL,
  `skill` text NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_role`
--

INSERT INTO `job_role` (`job_id`, `c_id`, `job_role`, `c_nm`, `skill`, `description`) VALUES
(1, 1, 'Backend Developer', 'Simform Solution Pvt. Ltd.', 'Programming Language, Version Control, Problem Solving, APIs, Security, Data Structure etc.', 'The digital landscape continues to evolve at a rapid pace, and  remains on the cutting edge with innovative website designs. We’re looking for a skilled back-end developer to join our team of creators who are consistently raising the bar for user experience. Working behind the scenes, the ideal candidate will have a unique blend of technical expertise, insatiable curiosity, and analytical mindset. This person should be comfortable working independently as well as with a team in the design and development of mission-critical websites, applications, and layers of infrastructure. Experience with JavaScript, Amazon Web Services (AWS), Git, or MongoDB is helpful to succeed quickly in this role. The back-end developer will have an immediate effect on our business success as well as the success of our clients.'),
(2, 1, 'Backend Developer', 'Simform Solution Pvt. Ltd.', 'Programming Language, Version Control, Problem Solving, APIs, Security, Data Structure etc.', 'The digital landscape continues to evolve at a rapid pace, and  remains on the cutting edge with innovative website designs. We’re looking for a skilled back-end developer to join our team of creators who are consistently raising the bar for user experience. Working behind the scenes, the ideal candidate will have a unique blend of technical expertise, insatiable curiosity, and analytical mindset. This person should be comfortable working independently as well as with a team in the design and development of mission-critical websites, applications, and layers of infrastructure. Experience with JavaScript, Amazon Web Services (AWS), Git, or MongoDB is helpful to succeed quickly in this role. The back-end developer will have an immediate effect on our business success as well as the success of our clients.'),
(3, 1, 'Backend Developer', 'Simform Solution Pvt. Ltd.', 'Programming Language, Version Control, Problem Solving, APIs, Security, Data Structure etc.', 'The digital landscape continues to evolve at a rapid pace, and  remains on the cutting edge with innovative website designs. We’re looking for a skilled back-end developer to join our team of creators who are consistently raising the bar for user experience. Working behind the scenes, the ideal candidate will have a unique blend of technical expertise, insatiable curiosity, and analytical mindset. This person should be comfortable working independently as well as with a team in the design and development of mission-critical websites, applications, and layers of infrastructure. Experience with JavaScript, Amazon Web Services (AWS), Git, or MongoDB is helpful to succeed quickly in this role. The back-end developer will have an immediate effect on our business success as well as the success of our clients.'),
(4, 1, 'Backend Developer', 'Simform Solution Pvt. Ltd.', 'Programming Language, Version Control, Problem Solving, APIs, Security, Data Structure etc.', 'The digital landscape continues to evolve at a rapid pace, and  remains on the cutting edge with innovative website designs. We’re looking for a skilled back-end developer to join our team of creators who are consistently raising the bar for user experience. Working behind the scenes, the ideal candidate will have a unique blend of technical expertise, insatiable curiosity, and analytical mindset. This person should be comfortable working independently as well as with a team in the design and development of mission-critical websites, applications, and layers of infrastructure. Experience with JavaScript, Amazon Web Services (AWS), Git, or MongoDB is helpful to succeed quickly in this role. The back-end developer will have an immediate effect on our business success as well as the success of our clients.'),
(5, 2, 'Backend Developer', 'Yudiz Solutions Pvt. Ltd.', 'Programming Language, Version Control, Problem Solving, APIs, Security, Data Structure etc.', 'The digital landscape continues to evolve at a rapid pace, and  remains on the cutting edge with innovative website designs. We’re looking for a skilled back-end developer to join our team of creators who are consistently raising the bar for user experience. Working behind the scenes, the ideal candidate will have a unique blend of technical expertise, insatiable curiosity, and analytical mindset. This person should be comfortable working independently as well as with a team in the design and development of mission-critical websites, applications, and layers of infrastructure. Experience with JavaScript, Amazon Web Services (AWS), Git, or MongoDB is helpful to succeed quickly in this role. The back-end developer will have an immediate effect on our business success as well as the success of our clients.'),
(6, 2, 'Blockchain Developer', 'Yudiz Solutions Pvt. Ltd.', 'Smart Contracts, Blockchain Architecture, Cryptography, Data Structure, Programming Languages', 'We are driving innovation and technology by building efficient and performance-oriented software and applications. We are on the lookout for a PHP developer to create PHP scripts to manage all the backend data services. An ideal PHP programmer will work hand-in-hand with the frontend team to deliver flawless integration of data in the server. The PHP developer candidate will have to have a deep knowledge of PHP web frameworks. We are looking for a problem-solver who lives and breathes all things PHP and is adept at popular PHP frameworks.'),
(7, 2, 'Android Developer', 'Yudiz Solutions Pvt. Ltd.', 'debugging, Coding Languages, Development Tools, XML, Version Control, Collaborations, Communication, Analytical Thinking, Multitasking', 'We are looking for an Android developer responsible for the development and maintenance of applications aimed at a vast number of diverse Android devices. Your primary focus will be the development of Android applications and their integration with back-end services. You will be working along-side other engineers and developers working on different layers of the infrastructure. Therefore, commitment to collaborative problem solving, sophisticated design, and creating quality products is essential.'),
(8, 3, 'Design(UI/UX)', 'Synoverge Technologies Pvt. Ltd.', 'Effective Communication, Problem-solving abilities, Adaptability, Wireframing, Interaction design', 'We are looking for a UI/UX Designer to turn our software into easy-to-use products for our clients.\r\n\r\nUI/UX Designer responsibilities include gathering user requirements, designing graphic elements and building navigation components. To be successful in this role, you should have experience with design software and wireframe tools. If you also have a portfolio of professional design projects that includes work with web/mobile applications, we’d like to meet you.\r\n\r\nUltimately, you’ll create both functional and appealing features that address our clients’ needs and help us grow our customer base.'),
(9, 3, 'Software Engineer', 'Synoverge Technologies Pvt. Ltd.', 'Problem-solving, Software Testing, Software Development, Programming Languages', 'We are looking for a passionate Software Engineer to design, develop and install software solutions.\r\n\r\nSoftware Engineer responsibilities include gathering user requirements, defining system functionality and writing code in various languages, like Java, Ruby on Rails or .NET programming languages (e.g. C++ or JScript.NET.) Our ideal candidates are familiar with the software development life cycle (SDLC) from preliminary system analysis to tests and deployment.\r\n\r\nUltimately, the role of the Software Engineer is to build high-quality, innovative and fully performing software that complies with coding standards and technical design.'),
(10, 3, 'Java Developer', 'Synoverge Technologies Pvt. Ltd.\\', 'Proficiency in Java, Software Design, GUI Framework, ', 'We seek a highly skilled and self-motivated individual to join our team as a Java developer. If you thrive in a fast-paced and challenging environment and are committed to delivering exceptional results, we would love to hear from you.\r\n\r\nAs a Java developer at our company, you will design, develop and maintain high-performance Java applications that meet the needs of our clients. You will also work on numerous projects, including web applications, mobile applications, and enterprise-level software systems, in an exciting, collaborative work environment. \r\n\r\nWe offer attractive compensation packages, comprehensive benefits, and ample growth opportunities within the company.'),
(11, 3, 'PHP Developer', 'Synoverge Technologies Pvt. Ltd.', 'HTML,CSS & JavaScrpit, PHP Framework, Database Languages, Webservers, CMS, Graphic Design Software', 'we are driving innovation and technology by building efficient and performance-oriented software and applications. We are on the lookout for a PHP developer to create PHP scripts to manage all the backend data services. An ideal PHP programmer will work hand-in-hand with the frontend team to deliver flawless integration of data in the server. The PHP developer candidate will have to have a deep knowledge of PHP web frameworks. We are looking for a problem-solver who lives and breathes all things PHP and is adept at popular PHP frameworks.'),
(12, 4, 'Java Developer', 'Tatvasoft', 'Proficiency in Java, Software Design, GUI Framework, ', 'We seek a highly skilled and self-motivated individual to join our team as a Java developer. If you thrive in a fast-paced and challenging environment and are committed to delivering exceptional results, we would love to hear from you.\r\n\r\nAs a Java developer at our company, you will design, develop and maintain high-performance Java applications that meet the needs of our clients. You will also work on numerous projects, including web applications, mobile applications, and enterprise-level software systems, in an exciting, collaborative work environment. \r\n\r\nWe offer attractive compensation packages, comprehensive benefits, and ample growth opportunities within the company.'),
(13, 5, 'Software Engineer', 'Rapidops', 'Problem-solving, Software Testing, Software Development, Programming Languages', 'We are looking for a passionate Software Engineer to design, develop and install software solutions.\r\n\r\nSoftware Engineer responsibilities include gathering user requirements, defining system functionality and writing code in various languages, like Java, Ruby on Rails or .NET programming languages (e.g. C++ or JScript.NET.) Our ideal candidates are familiar with the software development life cycle (SDLC) from preliminary system analysis to tests and deployment.\r\n\r\nUltimately, the role of the Software Engineer is to build high-quality, innovative and fully performing software that complies with coding standards and technical design.'),
(14, 5, 'PHP Developer', 'Rapidops', 'HTML,CSS & JavaScrpit, PHP Framework, Database Languages, Webservers, CMS, Graphic Design Software', 'We are driving innovation and technology by building efficient and performance-oriented software and applications. We are on the lookout for a PHP developer to create PHP scripts to manage all the backend data services. An ideal PHP programmer will work hand-in-hand with the frontend team to deliver flawless integration of data in the server. The PHP developer candidate will have to have a deep knowledge of PHP web frameworks. We are looking for a problem-solver who lives and breathes all things PHP and is adept at popular PHP frameworks.'),
(15, 6, 'Design (UI/UX)', 'Shaligram Infotech', 'Effective Communication, Problem-solving abilities, Adaptability, Wireframing, Interaction design', 'We are looking for a UI/UX Designer to turn our software into easy-to-use products for our clients.\r\n\r\nUI/UX Designer responsibilities include gathering user requirements, designing graphic elements and building navigation components. To be successful in this role, you should have experience with design software and wireframe tools. If you also have a portfolio of professional design projects that includes work with web/mobile applications, we’d like to meet you.\r\n\r\nUltimately, you’ll create both functional and appealing features that address our clients’ needs and help us grow our customer base.'),
(16, 6, 'Software Engineer', 'Shaligram Infotech', 'Problem-solving, Software Testing, Software Development, Programming Languages', 'We are looking for a passionate Software Engineer to design, develop and install software solutions.\r\n\r\nSoftware Engineer responsibilities include gathering user requirements, defining system functionality and writing code in various languages, like Java, Ruby on Rails or .NET programming languages (e.g. C++ or JScript.NET.) Our ideal candidates are familiar with the software development life cycle (SDLC) from preliminary system analysis to tests and deployment.\r\n\r\nUltimately, the role of the Software Engineer is to build high-quality, innovative and fully performing software that complies with coding standards and technical design.'),
(17, 7, 'Software Engineer', 'Intuz Solution Pvt. Ltd.', 'Problem-solving, Software Testing, Software Development, Programming Languages', 'We are looking for a passionate Software Engineer to design, develop and install software solutions.\r\n\r\nSoftware Engineer responsibilities include gathering user requirements, defining system functionality and writing code in various languages, like Java, Ruby on Rails or .NET programming languages (e.g. C++ or JScript.NET.) Our ideal candidates are familiar with the software development life cycle (SDLC) from preliminary system analysis to tests and deployment.\r\n\r\nUltimately, the role of the Software Engineer is to build high-quality, innovative and fully performing software that complies with coding standards and technical design.'),
(18, 7, 'PHP Developer', 'Intuz Solution Pvt. Ltd.', 'HTML,CSS & JavaScrpit, PHP Framework, Database Languages, Webservers, CMS, Graphic Design Software', 'We are driving innovation and technology by building efficient and performance-oriented software and applications. We are on the lookout for a PHP developer to create PHP scripts to manage all the backend data services. An ideal PHP programmer will work hand-in-hand with the frontend team to deliver flawless integration of data in the server. The PHP developer candidate will have to have a deep knowledge of PHP web frameworks. We are looking for a problem-solver who lives and breathes all things PHP and is adept at popular PHP frameworks.'),
(19, 8, 'Software Engineer', 'TSS Consultancy Pvt Ltd', 'Problem-solving, Software Testing, Software Development, Programming Languages', 'We are looking for a passionate Software Engineer to design, develop and install software solutions.\r\n\r\nSoftware Engineer responsibilities include gathering user requirements, defining system functionality and writing code in various languages, like Java, Ruby on Rails or .NET programming languages (e.g. C++ or JScript.NET.) Our ideal candidates are familiar with the software development life cycle (SDLC) from preliminary system analysis to tests and deployment.\r\n\r\nUltimately, the role of the Software Engineer is to build high-quality, innovative and fully performing software that complies with coding standards and technical design.'),
(20, 9, 'PHP Developer', 'Radix Web', 'HTML,CSS & JavaScrpit, PHP Framework, Database Languages, Webservers, CMS, Graphic Design Software', 'We are driving innovation and technology by building efficient and performance-oriented software and applications. We are on the lookout for a PHP developer to create PHP scripts to manage all the backend data services. An ideal PHP programmer will work hand-in-hand with the frontend team to deliver flawless integration of data in the server. The PHP developer candidate will have to have a deep knowledge of PHP web frameworks. We are looking for a problem-solver who lives and breathes all things PHP and is adept at popular PHP frameworks.'),
(21, 9, 'Android Developer', 'Radix Web', 'debugging, Coding Languages, Development Tools, XML, Version Control, Collaborations, Communication, Analytical Thinking, Multitasking', 'We are looking for an Android developer responsible for the development and maintenance of applications aimed at a vast number of diverse Android devices. Your primary focus will be the development of Android applications and their integration with back-end services. You will be working along-side other engineers and developers working on different layers of the infrastructure. Therefore, commitment to collaborative problem solving, sophisticated design, and creating quality products is essential.'),
(22, 10, 'Blockchain Developer', 'IBM Software Labs, ', 'Smart Contracts, Blockchain Architecture, Cryptography, Data Structure, Programming Languages', 'We are driving innovation and technology by building efficient and performance-oriented software and applications. We are on the lookout for a PHP developer to create PHP scripts to manage all the backend data services. An ideal PHP programmer will work hand-in-hand with the frontend team to deliver flawless integration of data in the server. The PHP developer candidate will have to have a deep knowledge of PHP web frameworks. We are looking for a problem-solver who lives and breathes all things PHP and is adept at popular PHP frameworks.'),
(23, 11, 'Software Engineer', 'Zuru Tech India Pvt. Ltd. ', 'Problem-solving, Software Testing, Software Development, Programming Languages', 'We are looking for a passionate Software Engineer to design, develop and install software solutions.\r\n\r\nSoftware Engineer responsibilities include gathering user requirements, defining system functionality and writing code in various languages, like Java, Ruby on Rails or .NET programming languages (e.g. C++ or JScript.NET.) Our ideal candidates are familiar with the software development life cycle (SDLC) from preliminary system analysis to tests and deployment.\r\n\r\nUltimately, the role of the Software Engineer is to build high-quality, innovative and fully performing software that complies with coding standards and technical design.'),
(24, 12, 'Java Developer', 'Infinnium', 'Proficiency in Java, Software Design, GUI Framework, ', 'We seek a highly skilled and self-motivated individual to join our team as a Java developer. If you thrive in a fast-paced and challenging environment and are committed to delivering exceptional results, we would love to hear from you.\r\n\r\nAs a Java developer at our company, you will design, develop and maintain high-performance Java applications that meet the needs of our clients. You will also work on numerous projects, including web applications, mobile applications, and enterprise-level software systems, in an exciting, collaborative work environment. \r\n\r\nWe offer attractive compensation packages, comprehensive benefits, and ample growth opportunities within the company.'),
(25, 12, 'Design (UI/UX)', 'Infinnium', 'Effective Communication, Problem-solving abilities, Adaptability, Wireframing, Interaction design', 'We are looking for a UI/UX Designer to turn our software into easy-to-use products for our clients.\r\n\r\nUI/UX Designer responsibilities include gathering user requirements, designing graphic elements and building navigation components. To be successful in this role, you should have experience with design software and wireframe tools. If you also have a portfolio of professional design projects that includes work with web/mobile applications, we’d like to meet you.\r\n\r\nUltimately, you’ll create both functional and appealing features that address our clients’ needs and help us grow our customer base.'),
(26, 13, 'Java Developer', 'Seaflux Technologies Pvt Ltd', 'Proficiency in Java, Software Design, GUI Framework, ', 'We seek a highly skilled and self-motivated individual to join our team as a Java developer. If you thrive in a fast-paced and challenging environment and are committed to delivering exceptional results, we would love to hear from you.\r\n\r\nAs a Java developer at our company, you will design, develop and maintain high-performance Java applications that meet the needs of our clients. You will also work on numerous projects, including web applications, mobile applications, and enterprise-level software systems, in an exciting, collaborative work environment. \r\n\r\nWe offer attractive compensation packages, comprehensive benefits, and ample growth opportunities within the company.'),
(27, 13, 'Design (UI/UX)', 'Seaflux Technologies Pvt Ltd', 'Effective Communication, Problem-solving abilities, Adaptability, Wireframing, Interaction design', 'We are looking for a UI/UX Designer to turn our software into easy-to-use products for our clients.\r\n\r\nUI/UX Designer responsibilities include gathering user requirements, designing graphic elements and building navigation components. To be successful in this role, you should have experience with design software and wireframe tools. If you also have a portfolio of professional design projects that includes work with web/mobile applications, we’d like to meet you.\r\n\r\nUltimately, you’ll create both functional and appealing features that address our clients’ needs and help us grow our customer base.'),
(29, 0, 'php developer', 'Simform Solution Pvt. Ltd.', 'abc', 'abc');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `id` int(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `pwd` varchar(10) NOT NULL,
  `cpwd` varchar(10) NOT NULL,
  `cno` varchar(10) NOT NULL,
  `city` varchar(20) NOT NULL,
  `state` varchar(20) NOT NULL,
  `country` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `bdate` date NOT NULL,
  `image` varchar(100) NOT NULL,
  `qualification` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`id`, `name`, `email`, `pwd`, `cpwd`, `cno`, `city`, `state`, `country`, `address`, `bdate`, `image`, `qualification`) VALUES
(1, 'Richa', 'richaj058.rj@gmail.com', '123456', '123456', '8238319784', 'Gondal', 'Gujarat', 'India', 'Maruti Nagar,Jetpur Road,Gondal', '2005-10-06', 'richa.jpg', 'BCA,MCA'),
(2, 'Kashish', 'kashish@gmail.com', '123456', '123456', '7284015174', 'Rajkot', 'Gujarat', 'India', 'Railnagar,Rajkot', '2004-11-30', 'kashish.jpg', 'BCA'),
(3, 'Anjali', 'anjali@gmail.com', '123456', '123456', '9512289587', 'Gondal', 'Gujarat', 'India', 'Gondal', '2004-12-21', 'anjali.jpg\r\n', 'Home Science'),
(4, 'Krisha ', 'krisha@gmail.com', '123456', '123456', '7990541911', 'Gondal', 'Gujarat', 'India', 'Geeta Nagar, Gondal', '2006-03-18', 'krisha.jpg', 'BBA'),
(5, 'Anjali Pitroda', 'anjalipitroda@gmail.com', '123456', '123456', '9512289587', 'Gondal', 'Gujarat', 'India', 'Gondal', '2004-12-21', 'anjali.jpg', 'Home Science'),
(6, 'Kashish Katakpara ', 'kashishkatakpara@gmail.com', '123456', '123456', '7284015174', 'Rajkot', 'Gujarat', 'INdia', 'Rajkot', '2004-11-30', 'kashish.jpg', 'BCA'),
(7, 'Riya', 'riyaj058.rj@gmail.com', 'riya', 'riya', '6354372852', 'Gondal', 'Gujarat', 'India', 'MAruti Nagar', '2012-07-18', 'riya.jpeg', 'BSC');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `company`
--
ALTER TABLE `company`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`con_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`f_id`);

--
-- Indexes for table `job_applied`
--
ALTER TABLE `job_applied`
  ADD PRIMARY KEY (`applied_id`);

--
-- Indexes for table `job_role`
--
ALTER TABLE `job_role`
  ADD PRIMARY KEY (`job_id`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `company`
--
ALTER TABLE `company`
  MODIFY `c_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `con_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `f_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `job_applied`
--
ALTER TABLE `job_applied`
  MODIFY `applied_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `job_role`
--
ALTER TABLE `job_role`
  MODIFY `job_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
