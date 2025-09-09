import React from "react";
import { Link, usePage } from "@inertiajs/react";
import {
    HomeIcon,
    UserGroupIcon,
    BookOpenIcon,
    ClipboardDocumentListIcon,
    AcademicCapIcon,
    Bars3Icon,
    TagIcon,
    ShoppingBagIcon,
    ReceiptPercentIcon,
    Cog6ToothIcon,
    LinkIcon,
    ChatBubbleLeftIcon,
} from "@heroicons/react/24/outline";
import { DocumentTextIcon } from "@heroicons/react/24/solid";

export default function Sidebar({ isOpen, setIsOpen }) {
    const { url } = usePage();
    const sidebarWidth = isOpen ? "w-56" : "w-20";
    const { auth } = usePage().props;

    const navItems = [
        { name: "لوحة التحكم", icon: HomeIcon, path: "/retailFlow" },
        {
            name: auth.user.system_type === "delivery" ? "السائقين " : "العملاء",
            icon: UserGroupIcon,
            path: "/retailFlow/customers",
        },
        {
            name:
                auth.user.system_type === "services"
                    ? "الخدمات"
                    : auth.user.system_type === "education"
                    ? "الدورات"
                    : auth.user.system_type === "realEstate"
                    ? "العقارات"
                    : auth.user.system_type === "delivery"
                    ? "الطلبات"
                    : auth.user.system_type === "travels"
                    ? "الرحلات"
                    : "المنتجات",
            icon: ShoppingBagIcon,
            path: "/retailFlow/products",
        },
        {
            name: "الفواتير",
            icon: ReceiptPercentIcon,
            path: "/retailFlow/invoices",
        },
        {
            name: "الربط بنظام خارجى ",
            icon: LinkIcon,
            path: "/retailFlow/api_access",
        },
        { name: "الربط بواتساب", icon: ChatBubbleLeftIcon, path: "/whatsapp" },
        {
            name: "الاعدادات",
            icon: Cog6ToothIcon,
            path: "/retailFlow/settings",
        },
    ];

    return (
        <div
            className={`fixed top-0 right-0 h-full z-40 flex flex-col
        bg-white dark:bg-gray-800 shadow-lg transition-all duration-300 ${sidebarWidth} ${
                isOpen ? "block" : "hidden sm:block"
            }`}
        >
            <div
                className={`flex items-center ${
                    isOpen ? "justify-between" : "justify-center"
                }
        px-4 py-4 border-b border-gray-200 dark:border-gray-700`}
            >
                <span
                    className={`text-xl font-bold text-gray-800 dark:text-gray-200 transition-all duration-300
          ${isOpen ? "opacity-100" : "opacity-0 hidden"}`}
                >
                    لوحة التحكم
                </span>
                <button
                    className="p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 transition"
                    onClick={() => setIsOpen(!isOpen)}
                    aria-label="Toggle sidebar"
                >
                    <Bars3Icon className="h-6 w-6 text-gray-700 dark:text-gray-200" />
                </button>
            </div>

            <nav className="flex-1 flex flex-col gap-2 mt-4">
                {navItems.map((item) => {
                    const Icon = item.icon;
                    const isActive = url === item.path;
                    return (
                        <Link
                            href={item.path}
                            key={item.name}
                            className={`flex items-center gap-4 px-4 py-3 mx-2 rounded-lg transition-all duration-200
                ${
                    isActive
                        ? "bg-primary text-white"
                        : "text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700"
                } ${isOpen ? "" : "justify-center"}`}
                        >
                            <Icon className="h-6 w-6 flex-shrink-0" />
                            <span
                                className={`text-base font-medium transition-all duration-200
                ${isOpen ? "opacity-100" : "opacity-0 hidden"}`}
                            >
                                {item.name}
                            </span>
                        </Link>
                    );
                })}
            </nav>
        </div>
    );
}
