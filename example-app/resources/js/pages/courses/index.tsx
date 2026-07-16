import { Head } from '@inertiajs/react';

type Course = {
    slug: string;
    title: string;
    description: string;
    level: string;
};

type CourseCatalogProps = {
    courses: Course[];
};

export default function CourseCatalog({ courses }: CourseCatalogProps) {
    return (
        <>
            <Head title="Courses" />

            <main className="min-h-screen bg-gray-50 px-6 py-12 text-gray-900">
                <div className="mx-auto max-w-5xl">
                    <header className="mb-8">
                        <h1 className="text-3xl font-bold">Каталог курсов</h1>

                        <p className="mt-2 text-gray-600">
                            Выберите курс для изучения.
                        </p>
                    </header>

                    {courses.length === 0 ? (
                        <div className="rounded-xl border border-dashed border-gray-300 bg-white p-8 text-center text-gray-500">
                            Курсы пока отсутствуют.
                        </div>
                    ) : (
                        <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                            {courses.map((course) => (
                                <article
                                    key={course.slug}
                                    className="rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md"
                                >
                                    <div className="mb-4 flex items-center justify-between gap-4">
                                        <h2 className="text-xl font-semibold">
                                            {course.title}
                                        </h2>

                                        <span className="rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-700">
                                            Уровень {course.level}
                                        </span>
                                    </div>

                                    <p className="text-sm text-gray-500">
                                        Идентификатор: {course.slug}
                                    </p>
                                    <p className="mt-3 text-sm text-gray-600">
                                        {course.description}
                                    </p>
                                </article>
                            ))}
                        </div>
                    )}
                </div>
            </main>
        </>
    );
}
