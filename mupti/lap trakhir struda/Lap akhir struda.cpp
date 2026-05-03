// stack_ram_demo.cpp
// Demo Undo/Redo menggunakan dua stack dengan alokasi ~100 MB per elemen.
// Compile: g++ -O2 -std=c++17 stack_ram_demo.cpp -o stack_ram_demo
// Windows (MSVC): cl /EHsc stack_ram_demo.cpp

#include <iostream>
#include <vector>
#include <string>
#include <memory>
#include <cstdlib>
#include <exception>
#include <limits>

#if defined(_WIN32) || defined(_WIN64)
#include <windows.h>
#endif

using namespace std;

constexpr size_t MB = 1024 * 1024;
constexpr size_t ELEMENT_SIZE_MB = 100;                // 100 MB per element
constexpr size_t ELEMENT_SIZE_BYTES = ELEMENT_SIZE_MB * MB;

struct BigElement {
    // allocate raw memory block of ELEMENT_SIZE_BYTES
    char* data;
    size_t size;
    BigElement(size_t s = ELEMENT_SIZE_BYTES) : data(nullptr), size(s) {
        // use malloc to allocate contiguous block
        data = (char*)std::malloc(size);
        if (!data) throw bad_alloc();
        // touch pages to ensure actual physical allocation (write)
        volatile char tmp = 0;
        for (size_t i = 0; i < size; i += 4096) { // touch every page (~4KB)
            data[i] = tmp;
        }
    }
    ~BigElement() {
        if (data) std::free(data);
        data = nullptr;
    }
    // non-copyable
    BigElement(const BigElement&) = delete;
    BigElement& operator=(const BigElement&) = delete;
    // movable
    BigElement(BigElement&& other) noexcept : data(other.data), size(other.size) {
        other.data = nullptr;
        other.size = 0;
    }
    BigElement& operator=(BigElement&& other) noexcept {
        if (this != &other) {
            if (data) std::free(data);
            data = other.data;
            size = other.size;
            other.data = nullptr;
            other.size = 0;
        }
        return *this;
    }
};

void clearConsole() {
#if defined(_WIN32) || defined(_WIN64)
    std::system("cls");
#else
    std::system("clear");
#endif
}

void pauseForEnter() {
    cout << "Press ENTER to continue...";
    string tmp;
    getline(cin, tmp);
}

void printHeader() {
    cout << "=== DEMO STACK RAM ===\n\n";
}

void printMenu() {
    cout << "Menu:\n";
    cout << "A -> Tambah aksi (push ke Undo) (otomatis menghapus Redo)\n";
    cout << "U -> Undo (pop Undo -> push Redo)\n";
    cout << "R -> Redo (pop Redo -> push Undo)\n";
    cout << "Q -> Keluar program\n";
    cout << "\nPilihan: ";
}

void printMemoryGraph(size_t undoCount, size_t redoCount) {
    size_t total = undoCount + redoCount;
    size_t totalMB = total * ELEMENT_SIZE_MB;
    cout << "\nMemory Graph:\n";
    // Show bar: one '#' per element (but limit shown width)
    auto printBar = [](const string& name, size_t count) {
        cout << name << ": ";
        size_t toShow = count;
        const size_t maxShow = 60; // avoid too wide lines
        if (toShow > maxShow) {
            // compress by grouping blocks
            size_t groups = toShow / 5;
            size_t rem = toShow % 5;
            for (size_t i = 0; i < groups; ++i) cout << "#####";
            for (size_t i = 0; i < rem; ++i) cout << "#";
            cout << " (" << count << " blocks)";
        } else {
            for (size_t i = 0; i < toShow; ++i) cout << "#";
            if (toShow == 0) cout << "(0 blocks)";
            else cout << " (" << count << " blocks)";
        }
        cout << "\n";
    };

    printBar("Undo", undoCount);
    printBar("Redo", redoCount);
    cout << "Total memory (approx): " << totalMB << " MB\n\n";
}

int main() {
    ios::sync_with_stdio(false);
    cin.tie(nullptr);

    size_t maxStackSize = 0;
    while (true) {
        clearConsole();
        printHeader();
        cout << "Pilih konfigurasi kapasitas stack (pilih angka):\n";
        cout << "1. Stack size 10 (±1 GB)\n";
        cout << "2. Stack size 30 (±3 GB)\n";
        cout << "3. Stack size 60 (±6 GB)\n";
        cout << "Pilih: ";
        string line;
        if (!getline(cin, line)) return 0;
        if (line.empty()) continue;
        char c = line[0];
        if (c == '1') { maxStackSize = 10; break; }
        if (c == '2') { maxStackSize = 30; break; }
        if (c == '3') { maxStackSize = 60; break; }
        cout << "Pilihan tidak valid. Coba lagi.\n";
        pauseForEnter();
    }

    vector<BigElement> undoStack; undoStack.reserve(maxStackSize);
    vector<BigElement> redoStack; redoStack.reserve(maxStackSize);

    bool running = true;
    while (running) {
        clearConsole();
        printHeader();
        cout << "Konfigurasi: max stack size = " << maxStackSize << " elemen ("
             << ELEMENT_SIZE_MB << " MB/elemen)\n\n";
        printMemoryGraph(undoStack.size(), redoStack.size());
        printMenu();

        string input;
        if (!getline(cin, input)) break;
        if (input.empty()) continue;
        char cmd = toupper(static_cast<unsigned char>(input[0]));

        try {
            if (cmd == 'A') {
                if (undoStack.size() >= maxStackSize) {
                    cout << "\nUndo stack sudah penuh (max " << maxStackSize << " elemen).\n";
                    pauseForEnter();
                    continue;
                }
                cout << "\nMenambah aksi... (mengalokasikan " << ELEMENT_SIZE_MB << " MB) \n";
                // allocate new element (might throw bad_alloc)
                BigElement e;
                // push to undo
                undoStack.push_back(std::move(e));
                // clear redo stack and free memory
                if (!redoStack.empty()) {
                    redoStack.clear(); // destructor of BigElement frees memory
                    // Some allocators may keep memory in process heap; OS RSS may not drop immediately.
                }
                cout << "Berhasil push ke Undo. Undo count = " << undoStack.size() << "\n";
                pauseForEnter();
            } else if (cmd == 'U') {
                if (undoStack.empty()) {
                    cout << "\nUndo stack kosong.\n";
                    pauseForEnter();
                    continue;
                }
                cout << "\nUndo: memindahkan 1 elemen dari Undo -> Redo\n";
                // move last element
                BigElement e = std::move(undoStack.back());
                undoStack.pop_back();
                // push into redo if not exceeding capacity
                if (redoStack.size() >= maxStackSize) {
                    cout << "Redo stack penuh, membuang elemen terakhir Redo untuk memberi ruang.\n";
                    redoStack.pop_back(); // free last redo
                }
                redoStack.push_back(std::move(e));
                cout << "Selesai. Undo=" << undoStack.size() << ", Redo=" << redoStack.size() << "\n";
                pauseForEnter();
            } else if (cmd == 'R') {
                if (redoStack.empty()) {
                    cout << "\nRedo stack kosong.\n";
                    pauseForEnter();
                    continue;
                }
                cout << "\nRedo: memindahkan 1 elemen dari Redo -> Undo\n";
                BigElement e = std::move(redoStack.back());
                redoStack.pop_back();
                if (undoStack.size() >= maxStackSize) {
                    cout << "Undo stack penuh, membuang elemen terakhir Undo untuk memberi ruang.\n";
                    undoStack.pop_back();
                }
                undoStack.push_back(std::move(e));
                cout << "Selesai. Undo=" << undoStack.size() << ", Redo=" << redoStack.size() << "\n";
                pauseForEnter();
            } else if (cmd == 'Q') {
                cout << "\nKeluar program. Membersihkan memori...\n";
                // clear both stacks to free memory
                redoStack.clear();
                undoStack.clear();
                running = false;
            } else {
                cout << "\nPerintah tidak dikenali.\n";
                pauseForEnter();
            }
        } catch (const bad_alloc& ex) {
            cout << "\nALERT: Gagal mengalokasikan memori: " << ex.what() << "\n";
            cout << "Coba konfigurasi lebih kecil atau kurangi jumlah aksi.\n";
            pauseForEnter();
        } catch (const exception& ex) {
            cout << "\nError: " << ex.what() << "\n";
            pauseForEnter();
        }
    }

    cout << "Program selesai. Terima kasih.\n";
    return 0;
}
