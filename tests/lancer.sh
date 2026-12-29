#!/usr/bin/env bash
# Compile chaque programme, l'exécute dans le simulateur et compare la sortie.
# Usage : bash tests/lancer.sh   (après avoir compilé le projet dans bin/)
cd "$(dirname "$0")/.." || exit 1
RACINE=$(pwd -W 2>/dev/null || pwd)
case "$(uname -s)" in MINGW*|MSYS*|CYGWIN*) SEP=";" ;; *) SEP=":" ;; esac
PY=$(command -v python3 || command -v python)
"$PY" --version >/dev/null 2>&1 || PY=python
TMP=$(mktemp -d); trap 'rm -rf "$TMP"' EXIT

# un <nom> <sortie attendue> <source> : un dossier par test, ils tournent en parallèle
un() {
    mkdir -p "$TMP/$1"; cd "$TMP/$1" || return
    printf '%s\n' "$3" > prog.tcl; : > entrees.txt
    java -cp "$RACINE/bin$SEP$RACINE/antlr-4.13.0-complete.jar" Main prog.tcl > compil.log 2>&1
    [ -f prog.asm ] && "$PY" "$RACINE/simproc.py" < /dev/null > simu.log 2>&1
    local obtenu; obtenu=$(cat sorties.txt 2>/dev/null)
    if [ "$obtenu" = "$2" ]; then echo "OK    $1"; else echo "ECHEC $1 : attendu '$2', obtenu '$obtenu'"; fi
}
m() {
    local source; source=$(cat)
    while [ "$(jobs -rp | wc -l)" -ge 4 ]; do wait -n; done
    un "$1" "$2" "$source" >> "$TMP/resultats" &
}

m arith 17 <<< 'int main() { int a = 3 + 2 * 7; print(a); return 0; }'
m sup 1 <<< 'int main() { bool a = 3 > 2; print(a); return 0; }'
m infeq 1101 <<< 'int main() { bool a = 2 <= 3; bool b = 3 <= 3; bool c = 4 <= 3; bool d = 4 >= 4; print(a); print(b); print(c); print(d); return 0; }'
m egal 10 <<< 'int main() { bool a = 2 == 2; bool b = 2 != 2; print(a); print(b); return 0; }'
m ou 1110 <<< 'int main() { bool t = true; bool f = false; bool a = t || f; bool b = f || t; bool c = t || t; bool d = f || f; print(a); print(b); print(c); print(d); return 0; }'
m ifelse 79 <<< 'int main() { int a = 7; int b = 9; if (a < b) { print(a); } else { print(b); } if (a > b) { print(a); } else { print(b); } return 0; }'
m while 120 <<< 'int main() { int n = 5; int r = 1; while (n > 1) { r = r * n; n = n - 1; } print(r); return 0; }'
m for 10 <<< 'int main() { int s = 0; for (int i = 0;, i < 5, i = i + 1;) s = s + i; print(s); return 0; }'
m fct 120 <<< 'int fact(int n) { int r = 1; while (n > 1) { r = r * n; n = n - 1; } return r; } int main() { int a = fact(5); print(a); return 0; }'
m retour 12 <<< 'int g(int n) { if (n > 3) { return 1; } return 2; } int main() { int a = g(5); int b = g(1); print(a); print(b); return 0; }'
m tab '[4, 5, 6]' <<< 'int main() { int[] t = {4, 5, 6}; print(t); return 0; }'
m tabacces 5 <<< 'int main() { int[] t = {4, 5, 6}; int a = t[1]; print(a); return 0; }'
m tab2x '[4, 5][4, 5]' <<< 'int main() { int[] t = {4, 5}; print(t); print(t); return 0; }'
m tab12 '[1, 2, 3, 4, 5, 6, 7, 8, 9, 10|11, 12]' <<< 'int main() { int[] t = {1,2,3,4,5,6,7,8,9,10,11,12}; print(t); return 0; }'
m tabaff '[4, 9]' <<< 'int main() { int[] t = {4, 5}; t[1] = 9; print(t); return 0; }'
m tabgrand '[4, 5, 0, 8]' <<< 'int main() { int[] t = {4, 5}; t[3] = 8; print(t); return 0; }'
m tabvide '7[1]' <<< 'int main() { int[] t; int[] u = {1}; t[12] = 7; int a = t[12]; print(a); print(u); return 0; }'
m tabfct '12' <<< 'auto f(auto x) { return {x}; } int main() { int[] a = f(1); int[] b = f(2); int c = a[0]; int d = b[0]; print(c); print(d); return 0; }'
m tab2d 6 <<< 'int main() { int[][] t = {{1,2},{3,4}}; t[1][0] = 6; int a = t[1][0]; print(a); return 0; }'
m input 10 < input
m testtcl '[42, 0, 0, 0, 0, 0, 0, 0, 0, 0|0, 0, 0, 0, 0, 123]' < test.tcl
m recur 120 <<< 'int fact(int n) { if (n <= 1) { return 1; } return n * fact(n - 1); } int main() { int a = fact(5); print(a); return 0; }'
m recur2 120 <<< 'int fact(int n) { if (n <= 1) { return 1; } return fact(n - 1) * n; } int main() { int a = fact(5); print(a); return 0; }'
m fib 55 <<< 'int fib(int n) { if (n < 2) { return n; } return fib(n - 1) + fib(n - 2); } int main() { int a = fib(10); print(a); return 0; }'
m imbrique 6 <<< 'int add(int a, int b) { return a + b; } int main() { int a = add(1, add(2, 3)); print(a); return 0; }'
m survit 1527 <<< 'int g(int n) { int z = n + 1; int y = z * 2; return y; } int main() { int a = 15; int b = 2; int c = g(b); int d = c + 1; print(a); print(b); print(d); return 0; }'
m retmain 1 <<< 'int main() { int a = 1; print(a); if (a == 1) { return 0; } print(a); return 0; }'
m print2d '[[1, 2], [3, 4]]' <<< 'int main() { int[][] t = {{1,2},{3,4}}; print(t); return 0; }'
m vide2d '[[], [], [0, 5]]' <<< 'int main() { int[][] t; t[2][1] = 5; print(t); return 0; }'
m erreurtype '' <<< 'int f(int a) { if (a > 1) { return true; } return 1; } int main() { int a = f(1); print(a); return 0; }'
d=''; s=0; e='0'; for i in $(seq 1 40); do d="$d int v$i = $i;"; e="$e + v$i"; done
m spill 820820 <<< "int main() { $d int s = $e; print(s); int u = $e; print(u); return 0; }"
m spillrecur 8206 <<< "int h(int n) { $d if (n == 0) { return 0; } int r = h(n - 1); int s = $e; return r + s; } int k(int n) { return n * 3; } int main() { int a = h(1); int b = k(2); print(a); print(b); return 0; }"
wait
sort "$TMP/resultats"
! grep -q '^ECHEC' "$TMP/resultats"
