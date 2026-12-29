<?php

namespace Database\Seeders;

use App\Models\AssessmentQuestion;
use App\Models\AssessmentSpecialty;
use Illuminate\Database\Seeder;

class AssessmentSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            ['slug' => 'laravel', 'name_ar' => 'تطوير Laravel', 'name_en' => 'Laravel Development', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['What is the primary purpose of Laravel Service Providers?', ['Bootstrapping and binding services into the container', 'Styling Blade templates', 'Compressing uploaded images', 'Running JavaScript in the browser'], 0],
                ['Which Eloquent feature prevents the N+1 query problem?', ['Lazy loading', 'Eager loading with with()', 'Query caching only', 'Route model binding'], 1],
                ['What Artisan command creates a migration and model together?', ['php artisan make:model Post -m', 'php artisan migrate:model Post', 'php artisan db:model Post', 'php artisan model:new Post'], 0],
                ['Which method protects a database row from concurrent updates inside a transaction?', ['lockForUpdate()', 'firstOrFail()', 'latest()', 'remember()'], 0],
                ['Where are middleware aliases registered in Laravel 11+?', ['app/Http/Kernel.php', 'bootstrap/app.php', 'config/routes.php', 'routes/console.php'], 1],
            ]],
            ['slug' => 'php-backend', 'name_ar' => 'تطوير PHP الخلفي', 'name_en' => 'PHP Backend', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['What does strict_types=1 enforce in PHP?', ['Strict scalar type checking for function calls', 'Immutable arrays', 'Automatic SQL escaping', 'Private constructors'], 0],
                ['Which operator checks both value and type equality?', ['==', '===', '!=', '<=>'], 1],
                ['What is Composer primarily used for in PHP?', ['Dependency management and autoloading', 'Image resizing', 'Web server hosting', 'CSS compilation'], 0],
                ['Which PHP 8 feature allows declaring and initializing class properties in the constructor?', ['Traits', 'Constructor property promotion', 'Namespaces', 'Closures'], 1],
                ['Which function securely hashes passwords in PHP?', ['md5()', 'sha1()', 'password_hash()', 'base64_encode()'], 2],
            ]],
            ['slug' => 'nodejs', 'name_ar' => 'تطوير Node.js', 'name_en' => 'Node.js Backend', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['What makes Node.js well-suited for I/O-bound applications?', ['Multi-threaded UI rendering', 'Non-blocking event-driven architecture', 'Static binary compilation only', 'Built-in SQL database'], 1],
                ['Which keyword handles a Promise result inside an async function?', ['defer', 'await', 'yield', 'sync'], 1],
                ['What file defines project dependencies in Node.js?', ['composer.json', 'package.json', 'node.yml', 'deps.toml'], 1],
                ['Which HTTP status code represents Created?', ['200', '201', '204', '301'], 1],
                ['What is middleware in Express.js?', ['Functions with access to request, response, and next()', 'A CSS preprocessor', 'A database engine', 'A compiler flag'], 0],
            ]],
            ['slug' => 'python-backend', 'name_ar' => 'تطوير Python الخلفي', 'name_en' => 'Python Backend', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['Which Python framework is known for automatic OpenAPI documentation and type hints?', ['FastAPI', 'Tkinter', 'PyGame', 'Matplotlib'], 0],
                ['What is a virtual environment (venv) used for?', ['Isolating project dependencies', 'Compiling C code', 'Managing DNS records', 'Encrypting PDF files'], 0],
                ['Which data type in Python is immutable?', ['list', 'dict', 'tuple', 'set'], 2],
                ['What does a Django migration do?', ['Applies model changes to the database schema', 'Compiles HTML templates', 'Deploys SSL certificates', 'Compresses JSON responses'], 0],
                ['Which built-in function returns the number of items in a list?', ['count()', 'size()', 'len()', 'length()'], 2],
            ]],
            ['slug' => 'frontend-html-css', 'name_ar' => 'تطوير الواجهات HTML/CSS', 'name_en' => 'Frontend HTML & CSS', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['Which CSS layout system is ideal for two-dimensional grids?', ['CSS Grid', 'Float', 'Position relative', 'Display inline'], 0],
                ['What does semantic HTML improve?', ['Accessibility and SEO', 'Database speed', 'Server memory', 'TLS encryption'], 0],
                ['Which property controls stacking order of positioned elements?', ['order', 'z-index', 'flex-grow', 'align-self'], 1],
                ['Which unit is relative to the root element font size?', ['em', 'rem', 'px', 'vh'], 1],
                ['Which HTML attribute provides alternative text for images?', ['title', 'caption', 'alt', 'src'], 2],
            ]],
            ['slug' => 'javascript', 'name_ar' => 'برمجة JavaScript', 'name_en' => 'JavaScript', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['Which declaration prevents reassigning the variable binding?', ['var', 'let', 'const', 'static'], 2],
                ['What does Array.prototype.map() return?', ['A new transformed array', 'A single number', 'Undefined', 'A boolean only'], 0],
                ['Which API makes asynchronous HTTP requests in modern browsers?', ['fetch()', 'alert()', 'prompt()', 'parseInt()'], 0],
                ['What is event bubbling in the DOM?', ['Events propagate upward from target to ancestors', 'Events delete child nodes', 'Events block CSS loading', 'Events reload the page'], 0],
                ['Which method parses a JSON string into a JavaScript object?', ['JSON.stringify()', 'JSON.parse()', 'Object.keys()', 'Array.from()'], 1],
            ]],
            ['slug' => 'typescript', 'name_ar' => 'برمجة TypeScript', 'name_en' => 'TypeScript', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['When are TypeScript types checked?', ['At compile time', 'Only in the database', 'Only after deployment', 'Never'], 0],
                ['Which keyword defines an object shape contract?', ['interface', 'module', 'package', 'yield'], 0],
                ['What does the union type string | number allow?', ['Either a string or a number', 'Both simultaneously as a tuple', 'Only null', 'Only arrays'], 0],
                ['Which type is safer than any because it requires narrowing before use?', ['unknown', 'object', 'void', 'never'], 0],
                ['Which file configures TypeScript compiler options?', ['tsconfig.json', 'ts.env', 'webpack.lock', 'types.ini'], 0],
            ]],
            ['slug' => 'react', 'name_ar' => 'تطوير React', 'name_en' => 'React Development', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['Which hook manages local component state in React?', ['useState', 'useStyle', 'useRoute', 'useDb'], 0],
                ['Why should list items have a unique key prop?', ['To help React identify changed items during reconciliation', 'To encrypt DOM nodes', 'To center text automatically', 'To increase font size'], 0],
                ['Which hook runs side effects after rendering?', ['useEffect', 'useId', 'useName', 'useStatic'], 0],
                ['How is data normally passed from parent to child component?', ['Via props', 'Via CSS variables only', 'Via cookies', 'Via localStorage only'], 0],
                ['What does lifting state up solve?', ['Sharing synchronized state between sibling components', 'Removing HTML tags', 'Compressing images', 'Skipping HTTP requests'], 0],
            ]],
            ['slug' => 'vuejs', 'name_ar' => 'تطوير Vue.js', 'name_en' => 'Vue.js Development', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['Which directive binds input value two-way in Vue?', ['v-if', 'v-model', 'v-for', 'v-show'], 1],
                ['Which Vue 3 API groups reactive logic cleanly inside setup()?', ['Composition API', 'Blade API', 'SQL API', 'Thread API'], 0],
                ['What is the difference between v-if and v-show?', ['v-if mounts/unmounts DOM; v-show toggles CSS display', 'Both delete the component', 'v-show triggers network calls', 'There is no difference'], 0],
                ['Which function creates a reactive primitive reference in Vue 3?', ['ref()', 'bind()', 'watchVar()', 'emit()'], 0],
                ['What is the official state management library for Vue 3?', ['Pinia', 'Redux Toolkit', 'Eloquent', 'Prisma'], 0],
            ]],
            ['slug' => 'tailwind-css', 'name_ar' => 'تصميم Tailwind CSS', 'name_en' => 'Tailwind CSS', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['What design approach does Tailwind CSS follow?', ['Utility-first CSS', 'Inline SQL styling', 'Table-based layout', 'Server-only styling'], 0],
                ['Which prefix applies a style only on medium screens and up?', ['sm:', 'md:', 'lg:', 'xl:'], 1],
                ['What utility creates horizontal spacing between flex children?', ['gap-*', 'leading-*', 'tracking-*', 'opacity-*'], 0],
                ['Which utility enables responsive flexbox wrapping?', ['flex-wrap', 'text-wrap', 'grid-flow', 'overflow-auto'], 0],
                ['Why is purging/scanning source templates important in Tailwind?', ['To keep the production CSS bundle very small', 'To add more fonts', 'To disable dark mode', 'To bypass caching'], 0],
            ]],
            ['slug' => 'mysql-database', 'name_ar' => 'قواعد بيانات MySQL', 'name_en' => 'MySQL Databases', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['What is the main benefit of adding an index on a filtered column?', ['Faster read/lookup performance', 'Smaller backup files', 'Automatic encryption', 'Removing foreign keys'], 0],
                ['Which SQL clause filters grouped aggregate results?', ['WHERE', 'HAVING', 'ORDER BY', 'LIMIT'], 1],
                ['Which storage engine supports transactions and foreign keys in MySQL?', ['MyISAM', 'InnoDB', 'MEMORY', 'CSV'], 1],
                ['What does ACID stand for in database transactions?', ['Atomicity, Consistency, Isolation, Durability', 'Access, Cache, Index, Data', 'Async, Cloud, Input, Disk', 'Auth, Cipher, Integrity, Dump'], 0],
                ['Which JOIN returns all rows from the left table and matched rows from the right?', ['INNER JOIN', 'LEFT JOIN', 'CROSS JOIN', 'SELF JOIN'], 1],
            ]],
            ['slug' => 'postgresql', 'name_ar' => 'قواعد بيانات PostgreSQL', 'name_en' => 'PostgreSQL', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['Which PostgreSQL type efficiently stores indexed JSON documents?', ['JSONB', 'TEXTXML', 'BLOBJS', 'VARCHAR2'], 0],
                ['Which command shows the actual execution plan and timings of a query?', ['EXPLAIN ANALYZE', 'SHOW STATUS', 'DESCRIBE PLAN', 'RUN TRACE'], 0],
                ['Which index type is commonly used for JSONB and full-text search in PostgreSQL?', ['GIN', 'CSV', 'HASHONLY', 'HEAP'], 0],
                ['What does MVCC allow in PostgreSQL?', ['Concurrent readers and writers without blocking each other', 'Disabling SQL constraints', 'Skipping WAL logs', 'Merging tables automatically'], 0],
                ['Which keyword prevents inserting duplicate rows on a unique conflict?', ['ON CONFLICT DO NOTHING', 'IGNORE DUPE', 'SKIP UNIQUE', 'FORCE INSERT'], 0],
            ]],
            ['slug' => 'redis-caching', 'name_ar' => 'التخزين المؤقت Redis', 'name_en' => 'Redis & Caching', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['Where does Redis primarily store data?', ['In memory (RAM)', 'On optical discs', 'Inside HTML comments', 'In browser cookies'], 0],
                ['What command sets an expiration time on a Redis key?', ['EXPIRE', 'DELAY', 'HOLD', 'SLEEP'], 0],
                ['Which strategy deletes or updates stale cache when source data changes?', ['Cache invalidation', 'DNS flushing', 'Port forwarding', 'Minification'], 0],
                ['Which Redis data structure is ideal for unique sets like online user IDs?', ['SET', 'STRING only', 'BITMAP only', 'FILE'], 0],
                ['What happens when a cache miss occurs?', ['Data is fetched from the primary store and optionally cached', 'The server shuts down', 'The user is logged out', 'The table is dropped'], 0],
            ]],
            ['slug' => 'rest-api', 'name_ar' => 'تصميم REST API', 'name_en' => 'REST API Design', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['Which HTTP method is idempotent and typically replaces a resource?', ['POST', 'PUT', 'PATCH', 'CONNECT'], 1],
                ['Which status code indicates unauthorized access due to missing/invalid auth?', ['200', '401', '404', '500'], 1],
                ['What does rate limiting protect an API from?', ['Abuse, brute-force, and excessive load', 'Long CSS files', 'Slow font rendering', 'Missing favicons'], 0],
                ['Why use cursor pagination for very large datasets?', ['Consistent performance without large OFFSET scans', 'Larger payload size', 'Disabling sorting', 'Random ordering'], 0],
                ['What is the purpose of an Idempotency-Key header?', ['Prevent duplicate side effects on retried requests', 'Compress images', 'Change TLS version', 'Skip authentication'], 0],
            ]],
            ['slug' => 'graphql', 'name_ar' => 'تطوير GraphQL', 'name_en' => 'GraphQL', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['What problem does GraphQL solve compared to rigid REST endpoints?', ['Over-fetching and under-fetching data', 'CSS specificity', 'Image compression', 'DNS resolution'], 0],
                ['Which operation modifies data on the server in GraphQL?', ['Query', 'Mutation', 'Fragment', 'Directive'], 1],
                ['What defines all available types and operations in GraphQL?', ['Schema', 'Stylesheet', 'Manifest', 'Cookie'], 0],
                ['Which tool helps batch and cache database loads to prevent N+1 in GraphQL?', ['DataLoader', 'Webpack', 'Prettier', 'Certbot'], 0],
                ['Which operation receives real-time updates in GraphQL?', ['Subscription', 'Projection', 'Commit', 'Rollback'], 0],
            ]],
            ['slug' => 'flutter', 'name_ar' => 'تطوير تطبيقات Flutter', 'name_en' => 'Flutter Mobile', 'category_ar' => 'تطبيقات الجوال', 'questions' => [
                ['Which programming language is used to build Flutter apps?', ['Dart', 'Swift', 'Kotlin', 'Ruby'], 0],
                ['Which widget type can rebuild when its internal state changes?', ['StatelessWidget', 'StatefulWidget', 'TextOnlyWidget', 'StaticBox'], 1],
                ['What does Hot Reload allow during development?', ['Injecting updated code while preserving app state', 'Publishing to the App Store', 'Compressing APK signatures', 'Deleting emulator data'], 0],
                ['Which layout widget arranges children vertically?', ['Row', 'Column', 'Stack', 'Wrap'], 1],
                ['Which file lists dependencies in a Flutter project?', ['pubspec.yaml', 'package.json', 'build.gradle.json', 'Podfile.txt'], 0],
            ]],
            ['slug' => 'react-native', 'name_ar' => 'تطوير React Native', 'name_en' => 'React Native', 'category_ar' => 'تطبيقات الجوال', 'questions' => [
                ['Which component renders a scrollable list efficiently in React Native?', ['FlatList', 'DivList', 'ScrollSpan', 'TableView'], 0],
                ['Which component displays text on screen in React Native?', ['<p>', '<span>', '<Text>', '<Label>'], 2],
                ['What tool simplifies building and deploying React Native apps?', ['Expo', 'Laravel Mix', 'Django Admin', 'Composer'], 0],
                ['Which layout algorithm does React Native use by default?', ['Flexbox', 'CSS Floats', 'HTML Tables', 'Print Grid'], 0],
                ['How do you handle platform-specific code for iOS vs Android?', ['Platform.OS', 'window.deviceType', 'document.platform', 'navigator.cpu'], 0],
            ]],
            ['slug' => 'ios-swift', 'name_ar' => 'تطوير تطبيقات iOS / Swift', 'name_en' => 'iOS Swift Development', 'category_ar' => 'تطبيقات الجوال', 'questions' => [
                ['What is SwiftUI?', ['A declarative UI framework for Apple platforms', 'An Android compiler', 'A SQL database', 'A web browser'], 0],
                ['What does an Optional (?) represent in Swift?', ['A value that may be present or nil', 'An immutable loop', 'A global constant', 'A background thread'], 0],
                ['Which keyword safely unwraps an optional value?', ['if let', 'try catch', 'switch null', 'var force'], 0],
                ['What IDE is officially used for iOS development?', ['Xcode', 'NetBeans', 'PhpStorm', 'Eclipse'], 0],
                ['Which memory management mechanism does Swift use?', ['Automatic Reference Counting (ARC)', 'Manual malloc only', 'PHP refcount', 'None'], 0],
            ]],
            ['slug' => 'android-kotlin', 'name_ar' => 'تطوير Android / Kotlin', 'name_en' => 'Android Kotlin', 'category_ar' => 'تطبيقات الجوال', 'questions' => [
                ['Which modern declarative UI toolkit is recommended for Android?', ['Jetpack Compose', 'Swing', 'Flash', 'Silverlight'], 0],
                ['What is Kotlin null safety designed to prevent?', ['NullPointerException crashes', 'Slow CSS animations', 'SQL syntax errors', 'Broken images'], 0],
                ['Which keyword declares a read-only variable in Kotlin?', ['val', 'var', 'let', 'dim'], 0],
                ['What handles asynchronous non-blocking work cleanly in Kotlin?', ['Coroutines', 'Applet threads', 'GOTO labels', 'Broadcast receivers only'], 0],
                ['Which architecture component survives configuration changes like screen rotation?', ['ViewModel', 'Toast', 'Intent', 'Manifest'], 0],
            ]],
            ['slug' => 'wordpress', 'name_ar' => 'تطوير WordPress', 'name_en' => 'WordPress Development', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['Which two hook types allow extending WordPress behavior?', ['Actions and Filters', 'Routes and Views', 'Events and Pipes', 'Models and Seeders'], 0],
                ['What is the safest way to customize a parent theme?', ['Create a child theme', 'Edit WordPress core files', 'Disable PHP errors', 'Delete wp-config.php'], 0],
                ['Which function escapes output safely for HTML attributes?', ['esc_attr()', 'echo_raw()', 'print_html()', 'dump()'], 0],
                ['What does wp_nonce_field() protect against?', ['Cross-Site Request Forgery (CSRF)', 'Slow images', 'Missing CSS', 'DNS leaks'], 0],
                ['Which database class is used for safe prepared queries in WordPress?', ['$wpdb', '$mysql', '$pdo_core', '$wp_sql'], 0],
            ]],
            ['slug' => 'shopify', 'name_ar' => 'تطوير متاجر Shopify', 'name_en' => 'Shopify Development', 'category_ar' => 'تجارة إلكترونية', 'questions' => [
                ['Which templating language do Shopify themes use?', ['Liquid', 'Blade', 'Twig', 'EJS'], 0],
                ['Which file typically holds global theme settings schema?', ['config/settings_schema.json', 'app/theme.php', 'styles/global.ini', 'theme.xml'], 0],
                ['What are reusable customizable page blocks in Shopify Online Store 2.0 called?', ['Sections', 'Servlets', 'Daemons', 'Controllers'], 0],
                ['What CLI tool is used to develop and push Shopify themes?', ['Shopify CLI', 'Artisan', 'Cargo', 'Maven'], 0],
                ['Which API is preferred for building custom Shopify storefronts?', ['Storefront GraphQL API', 'SOAP v1', 'FTP API', 'XML-RPC'], 0],
            ]],
            ['slug' => 'woocommerce', 'name_ar' => 'إعداد متاجر WooCommerce', 'name_en' => 'WooCommerce', 'category_ar' => 'تجارة إلكترونية', 'questions' => [
                ['Which platform does WooCommerce run on top of?', ['WordPress', 'Magento', 'Drupal', 'Ghost'], 0],
                ['What should be enabled on checkout pages for PCI safety?', ['HTTPS / SSL with hosted payment gateways', 'Plain HTTP', 'Saving raw CVV in comments', 'Public debug mode'], 0],
                ['What is a variable product in WooCommerce?', ['A product with options like size or color', 'A draft blog post', 'A coupon code', 'A shipping zone'], 0],
                ['What improves WooCommerce store performance under load?', ['Object caching and optimized product queries', 'Installing 80 random plugins', 'Disabling CDN', 'Using uncompressed BMP images'], 0],
                ['Which setting defines delivery costs by country or region?', ['Shipping zones', 'Permalinks', 'Widgets', 'Menus'], 0],
            ]],
            ['slug' => 'devops-linux', 'name_ar' => 'إدارة خوادم Linux وDevOps', 'name_en' => 'DevOps & Linux', 'category_ar' => 'البنية التحتية والأمن', 'questions' => [
                ['Which command shows running processes and CPU/memory usage interactively?', ['top / htop', 'mkdir', 'chmod', 'ping'], 0],
                ['What does chmod 600 ~/.ssh/id_rsa enforce?', ['Only the file owner can read and write the private key', 'Everyone can execute it', 'Everyone can read it', 'The file is deleted'], 0],
                ['Which web server is commonly used as a reverse proxy in front of PHP-FPM or Octane?', ['Nginx', 'SQLite', 'Redis', 'Git'], 0],
                ['What is zero-downtime deployment designed to achieve?', ['Release updates without interrupting active users', 'Skip testing', 'Disable HTTPS', 'Clear the database'], 0],
                ['Which protocol securely encrypts remote terminal administration?', ['SSH', 'Telnet', 'FTP', 'HTTP'], 0],
            ]],
            ['slug' => 'docker-k8s', 'name_ar' => 'حاويات Docker وKubernetes', 'name_en' => 'Docker & Kubernetes', 'category_ar' => 'البنية التحتية والأمن', 'questions' => [
                ['What file defines instructions to build a Docker image?', ['Dockerfile', 'docker.php', 'container.env', 'image.xml'], 0],
                ['What is the smallest deployable unit in Kubernetes?', ['Pod', 'Cluster', 'Ingress', 'ConfigMap'], 0],
                ['Why use multi-stage Docker builds?', ['To produce smaller and more secure final images', 'To run two databases inside one container', 'To disable caching', 'To expose root SSH'], 0],
                ['Which tool orchestrates multi-container setups locally?', ['Docker Compose', 'Composer', 'Pip', 'Homebrew'], 0],
                ['What Kubernetes resource manages external HTTP/HTTPS routing?', ['Ingress', 'Secret', 'DaemonSet', 'Volume'], 0],
            ]],
            ['slug' => 'aws-cloud', 'name_ar' => 'الحوسبة السحابية AWS', 'name_en' => 'AWS Cloud', 'category_ar' => 'البنية التحتية والأمن', 'questions' => [
                ['Which AWS service provides scalable object storage?', ['S3', 'EC2', 'IAM', 'Route 53'], 0],
                ['What is the principle of least privilege in IAM?', ['Grant only the minimum permissions required', 'Give every user AdministratorAccess', 'Share one root key', 'Disable MFA'], 0],
                ['Which AWS service distributes content globally with low latency (CDN)?', ['CloudFront', 'RDS', 'SQS', 'EBS'], 0],
                ['Which managed relational database service does AWS offer?', ['RDS', 'S3', 'Lambda', 'VPC'], 0],
                ['Which service handles serverless decoupled message queues?', ['SQS', 'EC2', 'EFS', 'KMS'], 0],
            ]],
            ['slug' => 'cybersecurity', 'name_ar' => 'أمن المعلومات والاختراق الأخلاقي', 'name_en' => 'Cybersecurity', 'category_ar' => 'البنية التحتية والأمن', 'questions' => [
                ['Which defense best prevents SQL injection?', ['Parameterized queries / prepared statements', 'Client-side regex only', 'Hiding URLs', 'Base64 encoding'], 0],
                ['What does IDOR stand for?', ['Insecure Direct Object Reference', 'Internal Database Order Rule', 'Identity Domain Override Request', 'Encrypted Data Output Record'], 0],
                ['Which HTTP header helps mitigate clickjacking attacks?', ['X-Frame-Options: DENY', 'Content-Length', 'Accept-Language', 'ETag'], 0],
                ['What is XSS primarily prevented by?', ['Contextual output escaping and strict CSP', 'Adding more RAM', 'Renaming CSS classes', 'Using GET requests'], 0],
                ['Why should secrets never be committed to Git?', ['Anyone with repo access or history can extract them', 'Git compresses them badly', 'They break CSS', 'They slow down PHP'], 0],
            ]],
            ['slug' => 'qa-testing', 'name_ar' => 'اختبار الجودة QA والأتمتة', 'name_en' => 'QA & Automated Testing', 'category_ar' => 'برمجة وتطوير', 'questions' => [
                ['Which test type verifies end-to-end user journeys in a real browser?', ['E2E test', 'Static lint', 'Syntax check', 'Minify test'], 0],
                ['What is regression testing?', ['Verifying existing features still work after changes', 'Deleting old tests', 'Testing only UI colors', 'Running production backups'], 0],
                ['What does a good bug report include?', ['Clear reproduction steps, expected vs actual result, and environment', 'Only "it is broken"', 'Database passwords', 'Unrelated screenshots'], 0],
                ['Which principle says unit tests should run fast and isolated?', ['Isolation and determinism', 'Shared mutable DB state', 'Manual clicking', 'Network dependency'], 0],
                ['What is mocking used for in automated tests?', ['Replacing external dependencies with controlled fakes', 'Slowing down CI', 'Skipping assertions', 'Deploying code'], 0],
            ]],
            ['slug' => 'data-analysis', 'name_ar' => 'تحليل البيانات', 'name_en' => 'Data Analysis', 'category_ar' => 'البيانات والذكاء الاصطناعي', 'questions' => [
                ['Which Python library is widely used for tabular data manipulation?', ['Pandas', 'Flask', 'Pillow', 'Selenium'], 0],
                ['What metric is less sensitive to extreme outliers than the mean?', ['Median', 'Maximum', 'Range', 'Sum'], 0],
                ['What is data cleaning?', ['Handling missing values, duplicates, and inconsistent formats', 'Drawing random charts', 'Deleting the database', 'Compressing PDFs'], 0],
                ['Which chart type best shows trends over time?', ['Line chart', 'Pie chart', 'Word cloud', 'Gauge only'], 0],
                ['What does correlation measure?', ['Strength and direction of a linear relationship between variables', 'Guaranteed causation', 'Database size', 'Server uptime'], 0],
            ]],
            ['slug' => 'power-bi', 'name_ar' => 'تقارير Power BI', 'name_en' => 'Power BI & BI', 'category_ar' => 'البيانات والذكاء الاصطناعي', 'questions' => [
                ['Which formula language is used for calculations in Power BI?', ['DAX', 'SQL only', 'PHP', 'CSS'], 0],
                ['What is Power Query used for?', ['Extracting, transforming, and loading (ETL) data', 'Sending emails', 'Hosting APIs', 'Designing logos'], 0],
                ['Which data modeling schema is generally recommended for Power BI?', ['Star schema', 'Single giant unnormalized blob', 'Circular many-to-many everywhere', 'Flat text files'], 0],
                ['What is a KPI visual designed to show?', ['Progress toward a measurable target', 'Raw source code', 'Server logs', 'User passwords'], 0],
                ['What does Row-Level Security (RLS) enforce?', ['Users only see data rows permitted for their role', 'Faster CSS loading', 'Larger fonts', 'Public access'], 0],
            ]],
            ['slug' => 'machine-learning', 'name_ar' => 'تعلم الآلة والذكاء الاصطناعي', 'name_en' => 'Machine Learning & AI', 'category_ar' => 'البيانات والذكاء الاصطناعي', 'questions' => [
                ['What happens when a model overfits training data?', ['High training accuracy but poor generalization on unseen data', 'It runs too fast', 'It uses zero memory', 'It has perfect test accuracy'], 0],
                ['Which split evaluates how well a model generalizes?', ['Train/validation/test split', 'Duplicating training rows', 'Dropping labels', 'Random renaming'], 0],
                ['Which task predicts a continuous numeric value?', ['Regression', 'Classification', 'Clustering', 'Tokenization'], 0],
                ['Which metric balances precision and recall?', ['F1-score', 'Disk I/O', 'Latency', 'Bitrate'], 0],
                ['What is feature scaling important for?', ['Algorithms sensitive to magnitude differences like gradient descent', 'Changing file names', 'Compressing PNGs', 'Writing SQL'], 0],
            ]],
            ['slug' => 'prompt-engineering', 'name_ar' => 'هندسة الأوامر والـ AI', 'name_en' => 'Prompt Engineering', 'category_ar' => 'البيانات والذكاء الاصطناعي', 'questions' => [
                ['What does few-shot prompting include?', ['Examples of desired input/output pairs inside the prompt', 'Empty prompts', 'Encrypted images', 'Zero instructions'], 0],
                ['What is hallucination in LLMs?', ['Generating confident but factually incorrect information', 'Slow internet speed', 'Running out of CSS', 'Syntax highlighting'], 0],
                ['Which technique grounds LLM answers using external retrieved documents?', ['RAG (Retrieval-Augmented Generation)', 'Minification', 'Obfuscation', 'Defragmentation'], 0],
                ['How does lowering temperature generally affect LLM output?', ['Makes output more deterministic and focused', 'Makes output more random', 'Deletes context', 'Changes language automatically'], 0],
                ['Why define a strict JSON schema when extracting data with an LLM?', ['To ensure reliable structured output for downstream code', 'To make responses slower', 'To increase randomness', 'To hide errors'], 0],
            ]],
            ['slug' => 'ui-ux-design', 'name_ar' => 'تصميم UI/UX', 'name_en' => 'UI/UX Design', 'category_ar' => 'التصميم والإبداع', 'questions' => [
                ['What is a wireframe used for?', ['Outlining layout structure and hierarchy before visual styling', 'Deploying production code', 'Setting server RAM', 'Writing unit tests'], 0],
                ['What is the primary goal of usability testing?', ['Observing real users to uncover friction points', 'Picking favorite colors', 'Increasing font count', 'Deleting documentation'], 0],
                ['What does visual hierarchy help users do?', ['Scan content quickly and focus on the most important actions', 'Read slower', 'Ignore buttons', 'Zoom out constantly'], 0],
                ['Which accessibility check ensures text is readable against its background?', ['Color contrast ratio (WCAG)', 'Audio bitrate', 'Frame rate', 'API latency'], 0],
                ['What is a design system?', ['Reusable components, tokens, and guidelines for consistent UI', 'A database backup', 'A git branch', 'A hosting plan'], 0],
            ]],
            ['slug' => 'figma', 'name_ar' => 'التصميم ببرنامج Figma', 'name_en' => 'Figma Design', 'category_ar' => 'التصميم والإبداع', 'questions' => [
                ['What does Auto Layout allow in Figma?', ['Responsive frames that resize dynamically with content', 'Exporting PHP classes', 'Running SQL queries', 'Recording video'], 0],
                ['Why use Components and Variants in Figma?', ['Maintain reusable UI elements with consistent states', 'Increase file size intentionally', 'Disable colors', 'Lock all frames'], 0],
                ['What are Design Variables/Tokens useful for?', ['Managing colors, spacing, and dark/light themes centrally', 'Replacing browsers', 'Encrypting PDFs', 'Deleting layers'], 0],
                ['What feature lets stakeholders click through screens before development?', ['Prototyping', 'Terminal', 'Minifier', 'Migration'], 0],
                ['Which format is best for exporting crisp icons from Figma?', ['SVG', 'BMP', 'TIFF', 'AVI'], 0],
            ]],
            ['slug' => 'graphic-design', 'name_ar' => 'التصميم الجرافيكي', 'name_en' => 'Graphic Design', 'category_ar' => 'التصميم والإبداع', 'questions' => [
                ['Which color mode is standard for professional printing?', ['CMYK', 'RGB', 'HEX', 'HSL'], 0],
                ['What is the key advantage of vector graphics?', ['Infinite scalability without losing sharpness', 'Smaller photo realism', 'Works only in dark mode', 'Cannot be printed'], 0],
                ['What resolution (DPI) is typically recommended for print materials?', ['300 DPI', '72 DPI', '16 DPI', '50 DPI'], 0],
                ['What is kerning in typography?', ['Adjusting space between specific pairs of letters', 'Choosing paper weight', 'Cropping photos', 'Adding drop shadows'], 0],
                ['Which file format supports transparency for web raster images?', ['PNG', 'JPG', 'BMP', 'DOC'], 0],
            ]],
            ['slug' => 'brand-identity', 'name_ar' => 'تصميم الهوية البصرية', 'name_en' => 'Brand Identity Design', 'category_ar' => 'التصميم والإبداع', 'questions' => [
                ['What does a brand guidelines book define?', ['Logo usage, color palette, typography, and tone rules', 'Employee salaries', 'Server IP addresses', 'SQL schemas'], 0],
                ['What makes a logo effective?', ['Simple, memorable, versatile, and legible at small sizes', 'Using 12 gradients and tiny text', 'Copying a competitor', 'Changing colors daily'], 0],
                ['Why test a logo in monochrome (black & white)?', ['To confirm its shape works without relying on color', 'To save screen brightness', 'To reduce font sizes', 'To skip printing'], 0],
                ['What is a brand color palette typically divided into?', ['Primary, secondary, and neutral accent colors', 'Only pure black', 'Random neon shades', 'Image filters only'], 0],
                ['What ensures brand consistency across web, social, and print?', ['Documented visual identity guidelines', 'Ad-hoc edits per post', 'Ignoring typography', 'Using different logos'], 0],
            ]],
            ['slug' => 'motion-graphics', 'name_ar' => 'الموشن جرافيك والأنيميشن', 'name_en' => 'Motion Graphics', 'category_ar' => 'التصميم والإبداع', 'questions' => [
                ['Which software is industry standard for motion graphics compositing?', ['Adobe After Effects', 'Microsoft Excel', 'Notepad++', 'pgAdmin'], 0],
                ['What does easing (Easy Ease) improve in animation?', ['Makes motion feel natural with smooth acceleration/deceleration', 'Increases file errors', 'Removes audio', 'Locks frame rate at 5fps'], 0],
                ['What is a keyframe?', ['A marker defining a property value at a specific point in time', 'A color swatch', 'A font weight', 'A subtitle track'], 0],
                ['Which frame rate is commonly used for smooth digital motion graphics?', ['30 or 60 fps', '4 fps', '2 fps', '1200 fps'], 0],
                ['What format enables lightweight vector animations on the web?', ['Lottie (JSON)', 'RAW BMP', 'WAV', 'ISO'], 0],
            ]],
            ['slug' => 'video-editing', 'name_ar' => 'مونتاج الفيديو', 'name_en' => 'Video Editing', 'category_ar' => 'التصميم والإبداع', 'questions' => [
                ['What is a J-cut in video editing?', ['Audio from the next scene starts before the video cuts', 'Video fades to yellow', 'Deleting the soundtrack', 'Doubling playback speed'], 0],
                ['What does color grading accomplish?', ['Creates a cohesive mood and visual tone across clips', 'Converts text to PDF', 'Generates subtitles', 'Lowers bitrate to zero'], 0],
                ['Which codec is widely supported for web MP4 delivery?', ['H.264', 'ProRes RAW', 'BMP', 'FLAC'], 0],
                ['Why use proxy files when editing 4K footage?', ['For smoother timeline playback on modest hardware', 'To delete original clips', 'To lower final export quality', 'To disable audio'], 0],
                ['What is the purpose of B-roll?', ['Supporting visual footage that enriches the main story', 'The login screen', 'Error logs', 'Background music only'], 0],
            ]],
            ['slug' => '3d-modeling', 'name_ar' => 'التصميم ثلاثي الأبعاد 3D', 'name_en' => '3D Modeling', 'category_ar' => 'التصميم والإبداع', 'questions' => [
                ['What is UV unwrapping?', ['Mapping a 3D mesh surface onto a 2D plane for texturing', 'Deleting polygons', 'Exporting audio', 'Compressing RAM'], 0],
                ['Which free open-source suite is popular for 3D modeling and rendering?', ['Blender', 'WordPad', 'Postman', 'Redis'], 0],
                ['What does low-poly modeling optimize for?', ['Real-time performance in games and web 3D', 'Maximum file size', 'Print paper thickness', 'Text formatting'], 0],
                ['What are PBR materials based on?', ['Physically Based Rendering properties like roughness and metallic', 'Random flat colors only', 'GIF compression', 'HTML tables'], 0],
                ['Which format is standard for delivering 3D assets on the web?', ['glTF / GLB', 'PSD', 'XLSX', 'MP3'], 0],
            ]],
            ['slug' => 'copywriting', 'name_ar' => 'كتابة المحتوى التسويقي', 'name_en' => 'Copywriting', 'category_ar' => 'محتوى وترجمة', 'questions' => [
                ['What does CTA stand for in copywriting?', ['Call To Action', 'Click Text Area', 'Content Table Archive', 'Color Theme Array'], 0],
                ['Which formula stands for Attention, Interest, Desire, Action?', ['AIDA', 'CRUD', 'HTML', 'FIFO'], 0],
                ['What makes a landing page headline effective?', ['Clearly communicates the core value proposition to the reader', 'Uses vague jargon', 'Hides the product benefit', 'Exceeds 60 words'], 0],
                ['Why emphasize benefits over just listing features?', ['Readers care about how the product solves their problem', 'Benefits use fewer letters', 'Features are illegal', 'SEO ignores features'], 0],
                ['What should be aligned with your brand voice?', ['Tone, vocabulary, and style across all messaging', 'Only the footer copyright', 'Server logs', 'Font file names'], 0],
            ]],
            ['slug' => 'technical-writing', 'name_ar' => 'الكتابة التقنية والتوثيق', 'name_en' => 'Technical Writing', 'category_ar' => 'محتوى وترجمة', 'questions' => [
                ['What is the top priority of technical documentation?', ['Clarity, accuracy, and easy scannability', 'Using poetic metaphors', 'Hiding prerequisites', 'Long unbroken paragraphs'], 0],
                ['Which lightweight markup language is standard for developer READMEs?', ['Markdown', 'COBOL', 'Assembly', 'PostScript'], 0],
                ['What should an API endpoint doc always include?', ['Method, URL, parameters, auth requirements, and example responses', 'Only the endpoint name', 'Developer passwords', 'Unrelated images'], 0],
                ['Why write instructions in numbered steps?', ['To guide the reader sequentially through procedures', 'To increase word count', 'To replace code', 'To confuse beginners'], 0],
                ['What is a changelog used for?', ['Tracking versioned updates, fixes, and breaking changes', 'Storing user emails', 'Running backups', 'Styling pages'], 0],
            ]],
            ['slug' => 'translation-en-ar', 'name_ar' => 'الترجمة إنجليزي ↔ عربي', 'name_en' => 'English-Arabic Translation', 'category_ar' => 'محتوى وترجمة', 'questions' => [
                ['What is localization (L10n) compared to literal translation?', ['Adapting meaning, tone, and cultural context for the target audience', 'Translating word-for-word blindly', 'Deleting idioms', 'Changing font size'], 0],
                ['What does a glossary ensure in a large translation project?', ['Terminology consistency across all documents', 'Faster internet', 'Smaller images', 'Automatic SEO'], 0],
                ['Choose the best English translation for "موعد التسليم النهائي":', ['Final deadline', 'Morning break', 'Starting point', 'Extra fee'], 0],
                ['What is proofreading?', ['Final review for grammar, spelling, punctuation, and flow', 'Writing from scratch', 'Exporting to audio', 'Compressing PDFs'], 0],
                ['Which direction should Arabic UI translations support?', ['RTL (Right-to-Left)', 'LTR only', 'Vertical only', 'Diagonal'], 0],
            ]],
            ['slug' => 'seo', 'name_ar' => 'تحسين محركات البحث SEO', 'name_en' => 'Search Engine Optimization', 'category_ar' => 'تسويق ومبيعات', 'questions' => [
                ['What is the purpose of a meta description?', ['Summarizing the page to encourage clicks in search results', 'Encrypting HTTP traffic', 'Blocking crawlers', 'Caching images'], 0],
                ['Which file tells search engine crawlers which paths to crawl or disallow?', ['robots.txt', 'package.json', 'env.example', 'styles.css'], 0],
                ['What are Core Web Vitals primarily measuring?', ['Real-world loading, interactivity, and visual stability (LCP, INP, CLS)', 'Social likes', 'Email open rate', 'Ad spend'], 0],
                ['What does a canonical tag help prevent?', ['Duplicate content indexing issues', 'CSS overrides', 'SQL locks', 'XSS attacks'], 0],
                ['Which tag typically represents the main heading of a page?', ['<h1>', '<p>', '<br>', '<meta>'], 0],
            ]],
            ['slug' => 'google-ads', 'name_ar' => 'إعلانات جوجل Google Ads', 'name_en' => 'Google Ads & PPC', 'category_ar' => 'تسويق ومبيعات', 'questions' => [
                ['What does CPC stand for?', ['Cost Per Click', 'Clicks Per Campaign', 'Cost Per Channel', 'Conversion Page Count'], 0],
                ['What do negative keywords prevent?', ['Showing ads for irrelevant search queries', 'All impressions', 'Conversion tracking', 'Landing page loading'], 0],
                ['Which metric calculates clicks divided by impressions?', ['CTR (Click-Through Rate)', 'ROAS', 'CPC', 'LTV'], 0],
                ['What does Quality Score influence?', ['Ad rank and cost per click', 'Server RAM', 'Email deliverability', 'Domain age'], 0],
                ['Why connect conversion tracking to Google Ads?', ['To measure ROI and optimize bids for actual outcomes', 'To hide bounce rate', 'To increase spam', 'To slow the site'], 0],
            ]],
            ['slug' => 'meta-ads', 'name_ar' => 'إعلانات ميتا وسوشيال ميديا', 'name_en' => 'Meta Ads & Paid Social', 'category_ar' => 'تسويق ومبيعات', 'questions' => [
                ['What does ROAS measure?', ['Return On Ad Spend', 'Rate Of Account Signups', 'Reach Over All Sites', 'Ratio Of Active Sessions'], 0],
                ['What is the purpose of A/B testing ad creatives?', ['Comparing variants to find which drives better performance', 'Increasing ad errors', 'Blocking analytics', 'Turning off pixels'], 0],
                ['What is a lookalike audience?', ['New users who share traits with your best existing customers', 'Deleted followers', 'Bot accounts', 'Employee emails'], 0],
                ['What does retargeting focus on?', ['Re-engaging people who previously interacted with your brand', 'Random cold impressions only', 'Deleting cookies', 'Changing logos'], 0],
                ['Why monitor ad frequency?', ['To avoid ad fatigue and rising costs', 'To increase page size', 'To change font family', 'To disable mobile'], 0],
            ]],
            ['slug' => 'social-media-management', 'name_ar' => 'إدارة حسابات التواصل الاجتماعي', 'name_en' => 'Social Media Management', 'category_ar' => 'تسويق ومبيعات', 'questions' => [
                ['What is a content calendar used for?', ['Planning posts, campaigns, and publishing dates in advance', 'Storing passwords', 'Compiling code', 'Running SQL'], 0],
                ['Which metric reflects how actively followers interact with content?', ['Engagement rate', 'DNS TTL', 'Server CPU', 'File size'], 0],
                ['What should be done when a customer leaves a public complaint?', ['Respond politely, acknowledge the issue, and help resolve it', 'Ignore it forever', 'Argue aggressively', 'Delete the whole page'], 0],
                ['Why define content pillars?', ['To keep messaging balanced, consistent, and relevant to the audience', 'To post the same image daily', 'To ignore analytics', 'To remove branding'], 0],
                ['Which KPI tracks follower expansion over time?', ['Audience growth rate', 'Latency', 'Cache hit rate', 'Memory leak'], 0],
            ]],
            ['slug' => 'email-marketing', 'name_ar' => 'التسويق عبر البريد الإلكتروني', 'name_en' => 'Email Marketing', 'category_ar' => 'تسويق ومبيعات', 'questions' => [
                ['Which DNS records improve email deliverability and authentication?', ['SPF, DKIM, and DMARC', 'TXT only', 'FTP and SSH', 'PNG and SVG'], 0],
                ['What is email segmentation?', ['Grouping subscribers by behavior, interest, or stage for targeted messages', 'Sending random spam to everyone', 'Removing unsubscribe links', 'Using all-caps subjects'], 0],
                ['What metric tracks the percentage of recipients who opened an email?', ['Open rate', 'Bounce size', 'Latency', 'Scroll depth'], 0],
                ['Why must every marketing email include an unsubscribe option?', ['Legal compliance and protecting sender reputation', 'To reduce font size', 'To break links', 'To lower security'], 0],
                ['What is a drip campaign?', ['An automated sequence of timed emails triggered by user actions', 'A single manual invoice', 'A broken inbox', 'A server backup'], 0],
            ]],
            ['slug' => 'product-management', 'name_ar' => 'إدارة المنتجات الرقمية', 'name_en' => 'Product Management', 'category_ar' => 'أعمال وإدارة', 'questions' => [
                ['What does MVP stand for?', ['Minimum Viable Product', 'Most Valuable Plugin', 'Manual View Process', 'Multi Version Patch'], 0],
                ['What is the purpose of a product roadmap?', ['Communicating strategic priorities and planned outcomes over time', 'Listing every line of code', 'Managing HR payroll', 'Designing icons'], 0],
                ['What format is commonly used to write user stories?', ['As a [user], I want [goal], so that [benefit]', 'SELECT * FROM users', 'Error 500 trace', 'Hex color list'], 0],
                ['What does a prioritization framework like RICE evaluate?', ['Reach, Impact, Confidence, and Effort', 'RAM, IP, CPU, Ethernet', 'Font, Color, Grid, Icon', 'Price, Tax, Fee, Net'], 0],
                ['What is churn rate?', ['The rate at which customers stop using or paying for a product', 'CPU temperature', 'Page load time', 'Email length'], 0],
            ]],
            ['slug' => 'project-management', 'name_ar' => 'إدارة المشاريع (Agile/Scrum)', 'name_en' => 'Project Management', 'category_ar' => 'أعمال وإدارة', 'questions' => [
                ['What is a Sprint in Scrum?', ['A fixed time-boxed iteration to deliver an increment of work', 'A yearly audit', 'A server restart', 'A design mockup'], 0],
                ['What is scope creep?', ['Uncontrolled expansion of project requirements without adjusting time/budget', 'Faster delivery', 'Clearing backlog bugs', 'Automated testing'], 0],
                ['What does a Daily Standup aim to surface?', ['Progress, next plan, and blockers', 'Detailed architecture debates', 'Budget invoices', 'Long status essays'], 0],
                ['What is a Retrospective meeting for?', ['Reflecting on what went well and improving the team process', 'Hiring new vendors', 'Blaming individuals', 'Canceling projects'], 0],
                ['What does a Kanban board visualize?', ['Work items moving through workflow stages and WIP limits', 'Database foreign keys', 'SSL certificates', 'CSS breakpoints'], 0],
            ]],
            ['slug' => 'financial-modeling', 'name_ar' => 'المحاسبة والتحليل المالي', 'name_en' => 'Financial Analysis & Excel', 'category_ar' => 'أعمال وإدارة', 'questions' => [
                ['Which financial statement shows revenues and expenses over a period?', ['Income Statement (P&L)', 'Balance Sheet only', 'Chart of Accounts', 'Invoice Draft'], 0],
                ['What is gross profit margin?', ['(Revenue - COGS) / Revenue', 'Assets + Liabilities', 'Cash - Tax', 'Debt / Equity'], 0],
                ['Which Excel function looks up values across rows in modern Excel?', ['XLOOKUP', 'CONCAT', 'TRIM', 'LEN'], 0],
                ['What does cash flow measure?', ['Actual inflow and outflow of cash in a business', 'Theoretical future wishes', 'Website visitors', 'Email clicks'], 0],
                ['What is the accounting equation?', ['Assets = Liabilities + Equity', 'Profit = Sales + Cost', 'Cash = Debt - Revenue', 'Tax = Assets / Sales'], 0],
            ]],
            ['slug' => 'customer-support', 'name_ar' => 'خدمة العملاء والعمليات', 'name_en' => 'Customer Support & Operations', 'category_ar' => 'أعمال وإدارة', 'questions' => [
                ['What does SLA stand for in customer support?', ['Service Level Agreement', 'Simple Log Array', 'Sales Lead Account', 'Support Link App'], 0],
                ['What is the best first step when handling an upset customer?', ['Empathize, listen carefully, and acknowledge their concern', 'Blame the customer immediately', 'Close the ticket silently', 'Send a generic emoji'], 0],
                ['What metric measures customer satisfaction after a support interaction?', ['CSAT', 'DNS', 'CPU', 'CTR'], 0],
                ['Why maintain a help center / knowledge base?', ['To empower self-service and reduce repetitive tickets', 'To hide pricing', 'To slow responses', 'To increase errors'], 0],
                ['What does escalation mean?', ['Transferring a complex issue to a higher-tier specialist with context', 'Deleting the ticket', 'Refusing to reply', 'Restarting the browser'], 0],
            ]],
        ];

        foreach ($catalog as $item) {
            $specialty = AssessmentSpecialty::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name_ar' => $item['name_ar'],
                    'name_en' => $item['name_en'],
                    'category_ar' => $item['category_ar'],
                    'is_active' => true,
                ],
            );

            $existingCount = $specialty->questions()->count();

            if ($existingCount === 0) {
                foreach ($item['questions'] as $q) {
                    AssessmentQuestion::query()->create([
                        'specialty_id' => $specialty->id,
                        'question' => $q[0],
                        'options' => $q[1],
                        'correct_index' => $q[2],
                        'difficulty' => 'medium',
                    ]);
                }
            }
        }
    }
}
