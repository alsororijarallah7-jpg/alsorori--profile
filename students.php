<?php
$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>
<section class="glass-effect rounded-3xl p-6 shadow-2xl">
  <div class="flex items-center justify-between mb-4">
    <h3 class="text-xl font-bold text-white">سجل الطلاب (من قاعدة البيانات)</h3>
    <span class="text-white/60 text-xs">
      <?php echo mysqli_num_rows($result); ?> طالب/ـة
    </span>
  </div>
  <div class="   overflow-x-auto">
    <table class=" min-w-full text-xs text-right">
      <thead>
        <tr class="border- border-white/10 text-white/60">
          <th class="py-2">#</th>
          <th class="py-2">اسم الطالب</th>
          <th class="py-2">الكود</th>
          <th class="py-2">الصف</th>
          <th class="py-2">تاريخ الإضافة</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-white/5">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
          <tr class="hover:bg-white/5 transition">
            <td class="py-2"><?php echo $row['id']; ?></td>
            <td class="py-2 font-semibold"><?php echo htmlspecialchars($row['name']); ?></td>
            <td class="py-2 text-white/70"><?php echo htmlspecialchars($row['code']); ?></td>
            <td class="py-2 text-white/70"><?php echo htmlspecialchars($row['grade']); ?></td>
            <td class="py-2 text-white/50"><?php echo $row['created_at']; ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</section>
