/**
 * Public demo of the application. Everything happens in the browser: nothing is sent or stored,
 * a reload starts again.
 */
document.addEventListener('alpine:init', () => {
    window.Alpine.data('demo', (data) => ({
        ...data,
        role: 'employee',
        screen: 'home',
        course: 0,
        lesson: 0,
        done: [[], [0, 1], []],
        results: [null, 100, null],
        quiz: { at: 0, chosen: [], checked: false, right: 0 },
        search: '',
        filter: 'all',
        newPerson: { name: '', department: data.departments[0] },
        reminded: [],
        assigned: [[true, true, true, true], [true, true, true, true], [true, false, false, true]],
        toast: '',
        toastTimer: null,
        tried: { employee: false, admin: false },

        switchRole(role) {
            this.role = role;
            this.screen = 'home';

            if (role === 'admin') {
                this.tried.admin = true;
            }
        },

        open(screen) {
            this.screen = screen;
            this.$nextTick(() => {
                const content = document.getElementById('demo-content');
                content.scrollTo({ top: 0 });

                // On phones the window does not scroll inside, so bring the new screen into view.
                if (content.getBoundingClientRect().top < 0) {
                    content.scrollIntoView();
                }
            });
        },

        notify(message) {
            this.toast = message;
            clearTimeout(this.toastTimer);
            this.toastTimer = setTimeout(() => (this.toast = ''), 3500);
        },

        /* Employee */
        openCourse(index) {
            this.course = index;
            this.open('course');
        },

        openLesson(index) {
            this.lesson = index;
            this.open('lesson');
        },

        lessonsDone(index) {
            return this.done[index].length;
        },

        progress(index) {
            const steps = this.courses[index].lessons.length + 1;
            const passed = this.passed(index) ? 1 : 0;

            return Math.round(((this.done[index].length + passed) / steps) * 100);
        },

        passed(index) {
            return this.results[index] !== null && this.results[index] >= 70;
        },

        unlocked(index) {
            return this.done[index].length === this.courses[index].lessons.length;
        },

        finishLesson() {
            if (!this.done[this.course].includes(this.lesson)) {
                this.done[this.course].push(this.lesson);
                this.notify('Lekcia dokončená, +10 XP');
            }

            if (this.lesson < this.courses[this.course].lessons.length - 1) {
                this.openLesson(this.lesson + 1);
            } else {
                this.open('course');
            }
        },

        startQuiz() {
            this.quiz = { at: 0, chosen: [], checked: false, right: 0 };
            this.open('quiz');
        },

        question() {
            return this.courses[this.course].questions[this.quiz.at];
        },

        choose(option) {
            if (this.quiz.checked) {
                return;
            }

            if (this.question().correct.length === 1) {
                this.quiz.chosen = [option];
            } else if (this.quiz.chosen.includes(option)) {
                this.quiz.chosen = this.quiz.chosen.filter((value) => value !== option);
            } else {
                this.quiz.chosen.push(option);
            }
        },

        isRight() {
            const correct = this.question().correct;

            return correct.length === this.quiz.chosen.length && correct.every((value) => this.quiz.chosen.includes(value));
        },

        check() {
            this.quiz.checked = true;

            if (this.isRight()) {
                this.quiz.right++;
            }
        },

        next() {
            const total = this.courses[this.course].questions.length;

            if (this.quiz.at < total - 1) {
                this.quiz = { at: this.quiz.at + 1, chosen: [], checked: false, right: this.quiz.right };

                return;
            }

            const score = Math.round((this.quiz.right / total) * 100);
            this.results[this.course] = Math.max(score, this.results[this.course] ?? 0);
            this.tried.employee = true;
            this.quiz.score = score;
            this.open('result');
        },

        xp() {
            const lessons = this.done.reduce((sum, list) => sum + list.length, 0);
            const tests = this.results.filter((score) => score !== null && score >= 70).length;

            return 40 + lessons * 10 + tests * 50;
        },

        level() {
            return Math.floor(this.xp() / 100) + 1;
        },

        badges() {
            return [
                { name: 'Prvá lekcia', text: 'Dokončili ste prvú lekciu.', earned: this.done.some((list) => list.length > 0) },
                { name: 'Prvý úspešný test', text: 'Test ste zvládli na prvýkrát.', earned: this.results.some((score) => score !== null && score >= 70) },
                { name: 'Bez chyby', text: 'Test na 100 %.', earned: this.results.includes(100) },
                { name: 'Lovec podvodov', text: 'Absolvovaný kurz o phishingu.', earned: this.passed(0) },
                { name: 'Všetko hotové', text: 'Všetky priradené kurzy.', earned: this.courses.every((course, index) => this.passed(index)) },
            ];
        },

        /* Administrator */
        me() {
            const average = [0, 1, 2].reduce((sum, index) => sum + this.progress(index), 0) / 3;
            const scores = this.results.filter((score) => score !== null);

            return {
                name: 'Vy (ukážkový zamestnanec)',
                department: 'Obchod',
                progress: Math.round(average),
                score: scores.length ? Math.round(scores.reduce((sum, score) => sum + score, 0) / scores.length) : null,
                seen: 'práve teraz',
                me: true,
            };
        },

        everyone() {
            return [this.me(), ...this.people];
        },

        listed() {
            const needle = this.search.trim().toLocaleLowerCase('sk');

            return this.everyone().filter(
                (person) =>
                    person.name.toLocaleLowerCase('sk').includes(needle) &&
                    (this.filter === 'all' || (this.filter === 'done') === (person.progress === 100)),
            );
        },

        finished() {
            return this.everyone().filter((person) => person.progress === 100).length;
        },

        average(list, key) {
            const values = list.map((item) => item[key]).filter((value) => value !== null);

            return values.length ? Math.round(values.reduce((sum, value) => sum + value, 0) / values.length) : 0;
        },

        departmentProgress(name) {
            return this.average(
                this.everyone().filter((person) => person.department === name),
                'progress',
            );
        },

        addPerson() {
            const name = this.newPerson.name.trim();

            if (!name) {
                return;
            }

            this.people.push({ name, department: this.newPerson.department, progress: 0, score: null, seen: 'pozvánka odoslaná' });
            this.newPerson.name = '';
            this.notify('Zamestnanec pridaný. V aplikácii by teraz dostal pozvánku e-mailom.');
        },

        remind(person) {
            this.reminded.push(person.name);
            this.notify('Pripomienka pre: ' + person.name);
        },

        assign(course, department) {
            this.assigned[course][department] = !this.assigned[course][department];
            this.notify(this.assigned[course][department] ? 'Kurz priradený oddeleniu' : 'Priradenie zrušené');
        },

        initials(name) {
            return name
                .split(' ')
                .slice(0, 2)
                .map((part) => part.replace('(', '').charAt(0).toUpperCase())
                .join('');
        },
    }));
});
