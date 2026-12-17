(function () {
    "use strict";

    var KEY = "sg-admin-language";
    var translations = {
        Dashboard: "ផ្ទាំងគ្រប់គ្រង",
        Products: "ផលិតផល",
        Categories: "ប្រភេទផលិតផល",
        Orders: "ការបញ្ជាទិញ",
        Payments: "ការទូទាត់",
        Customers: "អតិថិជន",
        Riders: "អ្នកដឹកជញ្ជូន",
        Banners: "បដាផ្សព្វផ្សាយ",
        "View store": "មើលហាង",
        Logout: "ចាកចេញ",
        Workspace: "ផ្ទៃការងារ",
        Overview: "ទិដ្ឋភាពទូទៅ",
        Catalog: "កាតាឡុក",
        "Delivery team": "ក្រុមដឹកជញ្ជូន",
        "Good morning,": "អរុណសួស្តី,",
        "Here is what is happening with your store today.":
            "នេះជាស្ថានភាពហាងរបស់អ្នកនៅថ្ងៃនេះ។",
        Refresh: "ធ្វើបច្ចុប្បន្នភាព",
        "Add product": "បន្ថែមផលិតផល",
        "Total revenue": "ចំណូលសរុប",
        "Total orders": "ការបញ្ជាទិញសរុប",
        "Total products": "ផលិតផលសរុប",
        Customers: "អតិថិជន",
        "Pending orders": "ការបញ្ជាទិញកំពុងរង់ចាំ",
        "Delivered orders": "ការបញ្ជាទិញបានដឹក",
        "Sales revenue": "ចំណូលពីការលក់",
        "Last 30 days": "៣០ ថ្ងៃចុងក្រោយ",
        "Best selling": "លក់ដាច់ជាងគេ",
        "Top products this month": "ផលិតផលលក់ដាច់ក្នុងខែនេះ",
        "View all": "មើលទាំងអស់",
        sold: "បានលក់",
        "Recent orders": "ការបញ្ជាទិញថ្មីៗ",
        "Latest customer deliveries": "ការដឹកជូនអតិថិជនចុងក្រោយ",
        Order: "ការបញ្ជាទិញ",
        Customer: "អតិថិជន",
        Phone: "លេខទូរស័ព្ទ",
        Address: "អាសយដ្ឋាន",
        Status: "ស្ថានភាព",
        "No orders yet": "មិនទាន់មានការបញ្ជាទិញទេ",
        "Total delivered today": "ដឹកបានសរុបថ្ងៃនេះ",
        "Total delivered this month": "ដឹកបានសរុបខែនេះ",
        "Top rider today": "អ្នកដឹកលេខ ១ ថ្ងៃនេះ",
        "Top rider this month": "អ្នកដឹកលេខ ១ ខែនេះ",
        deliveries: "ការដឹកជញ្ជូន",
        "Rider delivery performance": "ស្ថិតិការដឹកជញ្ជូនរបស់បុគ្គលិក",
        Date: "កាលបរិច្ឆេទ",
        View: "មើល",
        Rider: "អ្នកដឹកជញ្ជូន",
        "Active now": "កំពុងដឹកឥឡូវនេះ",
        "Delivery report": "របាយការណ៍ដឹកជញ្ជូន",
        "Rider performance": "ស្ថិតិអ្នកដឹកជញ្ជូន",
        orders: "ការបញ្ជាទិញ",
        "Create banner": "បង្កើតបដា",
        "Edit banner": "កែបដា",
        "Update the banner details and promo content.":
            "កែព័ត៌មាន និងខ្លឹមសារផ្សព្វផ្សាយរបស់បដា។",
        "Back to banners": "ត្រឡប់ទៅបដា",
        "Create Banner": "បង្កើតបដា",
        "Update Banner": "ធ្វើបច្ចុប្បន្នភាពបដា",
        Cancel: "បោះបង់",
        "Banners Management": "គ្រប់គ្រងបដា",
        "Create and manage promotional banners displayed on homepage":
            "បង្កើត និងគ្រប់គ្រងបដាផ្សព្វផ្សាយនៅទំព័រដើម",
        "Add New Banner": "បន្ថែមបដាថ្មី",
        Active: "សកម្ម",
        Inactive: "មិនសកម្ម",
        Edit: "កែប្រែ",
        Delete: "លុប",
        "No categories yet": "មិនទាន់មានប្រភេទផលិតផលទេ",
        "Organize products so customers can find them quickly.":
            "រៀបចំផលិតផល ដើម្បីឲ្យអតិថិជនស្វែងរកបានងាយ។",
        "Add category": "បន្ថែមប្រភេទ",
        Category: "ប្រភេទ",
        Products: "ផលិតផល",
        Actions: "សកម្មភាព",
        Save: "រក្សាទុក",
        Update: "ធ្វើបច្ចុប្បន្នភាព",
        "No products yet": "មិនទាន់មានផលិតផលទេ",
        "Manage your inventory and product availability.":
            "គ្រប់គ្រងស្តុក និងភាពមានផលិតផល។",
        "Create customer": "បង្កើតអតិថិជន",
        "Add Customer": "បន្ថែមអតិថិជន",
        "Create Customer": "បង្កើតអតិថិជន",
        Block: "បិទ",
        Unblock: "បើកវិញ",
        "Save new password": "រក្សាទុកពាក្យសម្ងាត់ថ្មី",
        "Review customer payments and approve pending transactions.":
            "ពិនិត្យការទូទាត់ និងអនុម័តប្រតិបត្តិការដែលកំពុងរង់ចាំ។",
        Approve: "អនុម័ត",
        Reject: "បដិសេធ",
        Reviewed: "បានពិនិត្យ",
        "No payments yet": "មិនទាន់មានការទូទាត់ទេ",
        "Edit Payment": "កែការទូទាត់",
        "Payment method": "វិធីទូទាត់",
        Amount: "ចំនួនទឹកប្រាក់",
        "Transaction reference": "លេខយោងប្រតិបត្តិការ",
        "Save changes": "រក្សាទុកការកែប្រែ",
        "Track delivery progress and payment status.":
            "តាមដានការដឹកជញ្ជូន និងស្ថានភាពការទូទាត់។",
        "All Status": "គ្រប់ស្ថានភាព",
        View: "មើល",
        "Print Invoice": "បោះពុម្ពវិក្កយបត្រ",
        "Update Status": "ធ្វើបច្ចុប្បន្នភាពស្ថានភាព",
        "Full name": "ឈ្មោះពេញ",
        "Unique email": "អ៊ីមែលតែមួយគត់",
        Password: "ពាក្យសម្ងាត់",
        "Confirm password": "បញ្ជាក់ពាក្យសម្ងាត់",
        "Profile photo": "រូបថតប្រវត្តិរូប",
        "Create staff accounts and manage your delivery team.":
            "បង្កើតគណនីបុគ្គលិក និងគ្រប់គ្រងក្រុមដឹកជញ្ជូន។",
        "Add new rider": "បន្ថែមអ្នកដឹកជញ្ជូន",
        "Staff accounts": "គណនីបុគ្គលិក",
        Today: "ថ្ងៃនេះ",
        "No rider accounts yet": "មិនទាន់មានគណនីអ្នកដឹកជញ្ជូនទេ",
        Back: "ត្រឡប់ក្រោយ",
        "Edit rider": "កែអ្នកដឹកជញ្ជូន",
        "Update staff details and access credentials.":
            "កែព័ត៌មានបុគ្គលិក និងសិទ្ធិចូលប្រើប្រាស់។",
        "Back to riders": "ត្រឡប់ទៅអ្នកដឹកជញ្ជូន",
        "Admin sign in": "ចូលប្រើប្រាស់ Admin",
        "Use your admin account to continue.":
            "ប្រើគណនី Admin របស់អ្នកដើម្បីបន្ត។",
        "Login as Admin": "ចូលជា Admin",
        "Customer login": "ចូលជាអតិថិជន",
    };

    function preserveWhitespace(value, translated) {
        var leading = value.match(/^\s*/)[0];
        var trailing = value.match(/\s*$/)[0];
        return leading + translated + trailing;
    }

    function translateElement(element, language) {
        if (!element.adminOriginal) element.adminOriginal = element.textContent;
        var original = element.adminOriginal;
        var key = original.trim();
        element.textContent =
            language === "km" && translations[key]
                ? preserveWhitespace(original, translations[key])
                : original;
    }

    function translateAttributes(language) {
        document
            .querySelectorAll("[placeholder], [title], [aria-label]")
            .forEach(function (element) {
                ["placeholder", "title", "aria-label"].forEach(
                    function (attribute) {
                        if (!element.hasAttribute(attribute)) return;
                        var key =
                            "data-admin-original-" +
                            attribute.toLowerCase();
                        if (!element.hasAttribute(key))
                            element.setAttribute(
                                key,
                                element.getAttribute(attribute),
                            );
                        var original = element.getAttribute(key);
                        element.setAttribute(
                            attribute,
                            language === "km" && translations[original]
                                ? translations[original]
                                : original,
                        );
                    },
                );
            });
    }

    function applyLanguage(language) {
        document.documentElement.setAttribute(
            "lang",
            language === "km" ? "km" : "en",
        );
        if (document.body)
            document.body.classList.toggle("admin-khmer", language === "km");
        var walker = document.createTreeWalker(
            document.body,
            NodeFilter.SHOW_TEXT,
        );
        var nodes = [];
        while (walker.nextNode()) nodes.push(walker.currentNode);
        nodes.forEach(function (node) {
            if (
                node.parentElement &&
                node.parentElement.closest(
                    "script, style, textarea, input, select",
                )
            )
                return;
            if (node.textContent.trim()) translateElement(node, language);
        });
        translateAttributes(language);
        var button = document.querySelector("[data-language-toggle]");
        if (button)
            button.textContent = language === "km" ? "English" : "ខ្មែរ";
        localStorage.setItem(KEY, language);
    }

    function init() {
        var language = localStorage.getItem(KEY) || "en";
        applyLanguage(language);
        var button = document.querySelector("[data-language-toggle]");
        if (button)
            button.addEventListener("click", function () {
                applyLanguage(localStorage.getItem(KEY) === "km" ? "en" : "km");
            });
    }

    if (document.readyState === "loading")
        document.addEventListener("DOMContentLoaded", init);
    else init();
})();
