import React, { useState } from "react";
import { Search } from "lucide-react";
import { UserPlus, Building, Dumbbell, Home, ShoppingCart, Heart, Film, Car, Coffee, BookOpen } from "lucide-react";

// Default export component (RTL Arabic)
export default function OnboardingNewCompany() {
  const allCategories = [
    { id: "gym", label: "جيم / لياقة", icon: <Dumbbell className="w-6 h-6" /> },
    { id: "real-estate", label: "عقارات", icon: <Home className="w-6 h-6" />, related: ["construction", "consultancy"] },
    { id: "restaurant", label: "مطاعم / كافيهات", icon: <Coffee className="w-6 h-6" /> },
    { id: "ecommerce", label: "متجر إلكتروني", icon: <ShoppingCart className="w-6 h-6" /> },
    { id: "salon", label: "صالون / تجميل", icon: <Heart className="w-6 h-6" /> },
    { id: "events", label: "تنظيم فعاليات", icon: <Film className="w-6 h-6" /> },
    { id: "auto", label: "ميكانيكا وورش", icon: <Car className="w-6 h-6" /> },
    { id: "photography", label: "تصوير فوتوغرافي", icon: <UserPlus className="w-6 h-6" /> },
    { id: "education", label: "تعليم وتدريب", icon: <BookOpen className="w-6 h-6" /> },
    { id: "hotel", label: "فندق وإقامة", icon: <Building className="w-6 h-6" /> },
    { id: "bakery", label: "مخبوزات", icon: <Coffee className="w-6 h-6" /> },
    { id: "retail", label: "تجزئة وبيع", icon: <ShoppingCart className="w-6 h-6" /> },
    { id: "healthcare", label: "رعاية صحية", icon: <Heart className="w-6 h-6" /> },
    { id: "logistics", label: "لوجستيك وتوصيل", icon: <Car className="w-6 h-6" /> },
    { id: "construction", label: "إستشارات/إنشاءات", icon: <Building className="w-6 h-6" />, related: ["real-estate", "consultancy"] },
    { id: "saas", label: "SaaS وتطبيقات", icon: <UserPlus className="w-6 h-6" /> },
    { id: "marketing", label: "وكالة تسويق", icon: <Film className="w-6 h-6" /> },
    { id: "consultancy", label: "استشارات", icon: <UserPlus className="w-6 h-6" />, related: ["real-estate", "construction"] },
    { id: "fashion", label: "موضة وأزياء", icon: <ShoppingCart className="w-6 h-6" /> },
    { id: "pharmacy", label: "صيدلية", icon: <Heart className="w-6 h-6" /> },
    { id: "supermarket", label: "سوبرماركت", icon: <ShoppingCart className="w-6 h-6" /> },
    { id: "sports", label: "رياضة وبطولات", icon: <Dumbbell className="w-6 h-6" /> },
    { id: "travel", label: "سياحة وسفر", icon: <Home className="w-6 h-6" /> },
    { id: "photostudio", label: "استوديو تصوير", icon: <UserPlus className="w-6 h-6" /> },
    { id: "delivery", label: "توصيل", icon: <Car className="w-6 h-6" /> },
    { id: "cleaning", label: "نظافة وخدمات", icon: <Home className="w-6 h-6" /> },
    { id: "agriculture", label: "زراعة", icon: <Heart className="w-6 h-6" /> },
    { id: "finance", label: "خدمات مالية", icon: <Building className="w-6 h-6" /> },
    { id: "jewelry", label: "مجوهرات", icon: <ShoppingCart className="w-6 h-6" /> },
  ];

  const [selected, setSelected] = useState([]);
  const [query, setQuery] = useState("");
  const [form, setForm] = useState({ company: "", email: "", phone: "", password: "", country: "" });

  const filtered = allCategories.filter(c => c.label.includes(query) || c.id.includes(query));

  function toggleCat(id) {
    const category = allCategories.find(c => c.id === id);
    if (!category) return;

    if (selected.includes(id)) {
      setSelected(prev => prev.filter(x => x !== id));
    } else {
      if (category.related) {
        const groupIds = [id, ...(category.related || [])];
        setSelected(prev => {
          const newSel = prev.filter(x => groupIds.includes(x));
          return [...new Set([...newSel, id])];
        });
      } else {
        setSelected([id]);
      }
    }
  }

  function handleInput(e) {
    setForm({ ...form, [e.target.name]: e.target.value });
  }

  function submit(e) {
    e.preventDefault();
    console.log({ form, selected });
    alert("تم إرسال بيانات التسجيل - هذه صفحة واجهة فقط (frontend)");
  }

  return (
    <div className="min-h-screen bg-gradient-to-tr from-black to-purple-900 flex items-center justify-center p-6" dir="rtl">
      <div className="w-full max-w-5xl bg-black/90 rounded-2xl shadow-2xl p-6 text-white">
        <div className="flex flex-col md:flex-row gap-6">
          {/* Left: Form */}
          <div className="md:w-1/2">
            <h2 className="text-2xl font-semibold mb-3 text-purple-400">تسجيل شركة جديدة</h2>
            <p className="text-sm text-gray-300 mb-6">ابدأ بإنشاء حساب شركتك واختر نشاطك التجاري لتهيئة النظام لك.</p>
            <form onSubmit={submit} className="space-y-4">
              <div>
                <label className="block text-sm mb-1">اسم الشركة</label>
                <input
                  name="company"
                  value={form.company}
                  onChange={handleInput}
                  required
                  className="w-full rounded-lg border border-purple-500 bg-black/40 p-3 text-white placeholder-gray-400"
                  placeholder="مثال: شركة المستقبل للخدمات"
                />
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label className="block text-sm mb-1">البريد الإلكتروني</label>
                  <input
                    name="email"
                    value={form.email}
                    onChange={handleInput}
                    required
                    type="email"
                    className="w-full rounded-lg border border-purple-500 bg-black/40 p-3 text-white placeholder-gray-400"
                    placeholder="email@domain.com"
                  />
                </div>
                <div>
                  <label className="block text-sm mb-1">رقم الهاتف</label>
                  <input
                    name="phone"
                    value={form.phone}
                    onChange={handleInput}
                    required
                    className="w-full rounded-lg border border-purple-500 bg-black/40 p-3 text-white placeholder-gray-400"
                    placeholder="01X XXX XXXX"
                  />
                </div>
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label className="block text-sm mb-1">كلمة المرور</label>
                  <input
                    name="password"
                    value={form.password}
                    onChange={handleInput}
                    required
                    type="password"
                    className="w-full rounded-lg border border-purple-500 bg-black/40 p-3 text-white placeholder-gray-400"
                    placeholder="كلمة مرور قوية"
                  />
                </div>
                <div>
                  <label className="block text-sm mb-1">الدولة</label>
                  <input
                    name="country"
                    value={form.country}
                    onChange={handleInput}
                    className="w-full rounded-lg border border-purple-500 bg-black/40 p-3 text-white placeholder-gray-400"
                    placeholder="مصر"
                  />
                </div>
              </div>

              <div>
                <label className="block text-sm mb-2">ابحث عن نشاط أو اختر من القائمة</label>
                <div className="flex items-center gap-2 border border-purple-500 rounded-lg p-2 bg-black/40">
                  <Search className="w-5 h-5 text-purple-400" />
                  <input
                    value={query}
                    onChange={e => setQuery(e.target.value)}
                    placeholder="ابحث عن نشاط (مثال: عقارات)"
                    className="flex-1 outline-none bg-transparent text-white placeholder-gray-400"
                  />
                </div>
              </div>

              <div>
                <label className="block text-sm mb-2">اختر النشاط</label>
                <div className="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-3 lg:grid-cols-4 gap-3 max-h-56 overflow-auto p-1">
                  {filtered.map(cat => (
                    <button
                      type="button"
                      key={cat.id}
                      onClick={() => toggleCat(cat.id)}
                      className={`flex items-center gap-3 p-3 rounded-lg border transition-shadow text-sm ${
                        selected.includes(cat.id)
                          ? "bg-purple-600 border-purple-400 shadow text-white"
                          : "bg-black/60 border-gray-600 text-gray-300"
                      }`}
                    >
                      <div className="w-10 h-10 bg-black/40 rounded-md flex items-center justify-center shadow-sm">{cat.icon}</div>
                      <div className="flex-1 text-right">{cat.label}</div>
                      <div className="text-xs">{selected.includes(cat.id) ? "مُختار" : "اختيار"}</div>
                    </button>
                  ))}
                </div>
              </div>

              <div className="flex items-center justify-between gap-3">
                <button type="submit" className="px-5 py-3 rounded-xl bg-purple-600 text-white font-medium shadow-md">
                  إنشاء حساب والانتقال
                </button>
                <button
                  type="button"
                  onClick={() => {
                    setForm({ company: "", email: "", phone: "", password: "", country: "" });
                    setSelected([]);
                  }}
                  className="px-4 py-2 rounded-lg border border-gray-500 text-gray-300"
                >
                  إعادة تعيين
                </button>
              </div>
            </form>
          </div>

          {/* Right: Visual / Benefits */}
          <div className="md:w-1/2 bg-black/60 rounded-xl p-5 flex flex-col justify-between">
            <div>
              <h3 className="text-lg font-semibold mb-2 text-purple-400">لماذا سيستمي؟</h3>
              <ul className="list-disc pr-5 text-sm text-gray-300 space-y-2">
                <li>لوحة تحكم مخصصة لشغلك.</li>
                <li>تقارير مالية ومتابعة عملائك بسهولة.</li>
                <li>ربط بوابات دفع وإرسال فواتير أوتوماتيكياً.</li>
              </ul>
            </div>

            <div className="mt-4">
              <h4 className="text-sm font-medium mb-2 text-purple-400">الأنشطة المختارة الآن:</h4>
              <div className="flex flex-wrap gap-2">
                {selected.length === 0 ? (
                  <span className="text-sm text-gray-400">لم تختر أي نشاط بعد</span>
                ) : (
                  selected.map(s => (
                    <span key={s} className="text-xs bg-purple-700 px-3 py-1 rounded-full">
                      {allCategories.find(c => c.id === s)?.label || s}
                    </span>
                  ))
                )}
              </div>
            </div>

            <div className="mt-6 text-xs text-gray-400">
              ملاحظة: هذه الصفحة واجهة فرونت اند جاهزة للدمج. يمكن توصيلها بسهولة بنهاية خلفية (API) وتعديل التصميم ليتوافق مع شعار سيستمي.
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
