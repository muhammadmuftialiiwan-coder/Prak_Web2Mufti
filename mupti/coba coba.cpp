#include <iostream>
using namespace std;

// Fungsi menghitung luas segitiga
float segitigakanda(float alas, float tinggi) {
    return 0.5 * alas * tinggi;
}

int main() {
    float a, t;

    // Segitiga 1
    cout << "Masukkan alas dan tinggi segitiga 1: ";
    cin >> a >> t;
    cout << "Luas segitiga 1 = " << segitigakanda(a, t) << endl;

    // Segitiga 2
    cout << "Masukkan alas dan tinggi segitiga 2: ";
    cin >> a >> t;
    cout << "Luas segitiga 2 = " << segitigakanda(a, t) << endl;

    // Segitiga 3
    cout << "Masukkan alas dan tinggi segitiga 3: ";
    cin >> a >> t;
    cout << "Luas segitiga 3 = " << segitigakanda(a, t) << endl;

    return 0;
}
